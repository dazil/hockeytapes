<?php

namespace App\Services;

use App\Models\NhlGame;
use App\Models\Recording;
use App\Services\PathNormalizer;

class RecordingImportService
{
    private array $teamNames = [];
    private bool $teamNamesLoaded = false;

    /**
     * Parse a CSV row and return parsed data with potential match
     */
    public function parseRow(array $row): array
    {
        if (count($row) < 2) {
            throw new \InvalidArgumentException('CSV row must have at least 2 columns (filename, path)');
        }

        $filename = trim($row[0]);
        $filePath = trim($row[1] ?? $filename);

        if (empty($filename)) {
            throw new \InvalidArgumentException('Filename cannot be empty');
        }

        // Load team names if not already loaded
        if (!$this->teamNamesLoaded) {
            $this->loadTeamNames();
        }

        // Parse filename
        $parsed = $this->parseFilename($filename);

        // Try to match to a game
        $match = $this->matchToGame($parsed);

        // Normalize path for storage (but keep original for preview)
        $normalizedPath = PathNormalizer::normalizeForStorage($filePath);

        return [
            'filename' => $filename,
            'file_path' => $filePath, // Keep original for preview display
            'normalized_path' => $normalizedPath, // Store this in database
            'parsed' => $parsed,
            'match' => $match,
            'potential_matches' => $this->findPotentialMatches($parsed),
        ];
    }

    /**
     * Parse filename to extract date and teams
     */
    public function parseFilename(string $filename): array
    {
        $result = [
            'date' => null,
            'away_team' => null,
            'home_team' => null,
        ];

        // Try to extract date (various formats)
        $datePatterns = [
            '/\b(\d{4})-(\d{2})-(\d{2})\b/',  // YYYY-MM-DD
            '/\b(\d{2})-(\d{2})-(\d{4})\b/',  // MM-DD-YYYY
            '/\b(\d{4})(\d{2})(\d{2})\b/',    // YYYYMMDD
            '/\b(\d{1,2})\/(\d{1,2})\/(\d{4})\b/', // M/D/YYYY
        ];

        foreach ($datePatterns as $pattern) {
            if (preg_match($pattern, $filename, $matches)) {
                try {
                    if (strlen($matches[1]) == 4) {
                        // YYYY-MM-DD or YYYYMMDD
                        $dateStr = $matches[1] . '-' . $matches[2] . '-' . $matches[3];
                    } else {
                        // MM-DD-YYYY or M/D/YYYY
                        $dateStr = $matches[3] . '-' . $matches[1] . '-' . $matches[2];
                    }
                    $date = \DateTime::createFromFormat('Y-m-d', $dateStr);
                    if ($date) {
                        $result['date'] = $date->format('Y-m-d');
                        break;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        // Try to extract team names
        $teams = $this->extractTeams($filename);
        if (count($teams) >= 2) {
            $result['away_team'] = $teams[0];
            $result['home_team'] = $teams[1];
        } elseif (count($teams) == 1) {
            $result['away_team'] = $teams[0];
        }

        return $result;
    }

    /**
     * Extract team names from filename
     */
    private function extractTeams(string $filename): array
    {
        $teams = [];
        $filenameUpper = strtoupper($filename);

        foreach ($this->teamNames as $teamName) {
            $teamUpper = strtoupper($teamName);
            
            // Try exact match first
            if (stripos($filenameUpper, $teamUpper) !== false) {
                $teams[] = $teamName;
                continue;
            }

            // Try matching common abbreviations
            $abbrev = $this->getTeamAbbreviation($teamName);
            if ($abbrev && stripos($filenameUpper, $abbrev) !== false) {
                $teams[] = $teamName;
            }
        }

        return array_unique($teams);
    }

    /**
     * Get team abbreviation
     */
    private function getTeamAbbreviation(string $teamName): ?string
    {
        $abbreviations = [
            'Toronto Maple Leafs' => 'TOR',
            'Montreal Canadiens' => 'MTL',
            'Boston Bruins' => 'BOS',
            'New York Rangers' => 'NYR',
            'Chicago Blackhawks' => 'CHI',
            'Detroit Red Wings' => 'DET',
            'Pittsburgh Penguins' => 'PIT',
            'Philadelphia Flyers' => 'PHI',
            'Washington Capitals' => 'WSH',
            'Tampa Bay Lightning' => 'TB',
            'Florida Panthers' => 'FLA',
            'Carolina Hurricanes' => 'CAR',
            'New York Islanders' => 'NYI',
            'New Jersey Devils' => 'NJD',
            'Buffalo Sabres' => 'BUF',
            'Ottawa Senators' => 'OTT',
            'Edmonton Oilers' => 'EDM',
            'Calgary Flames' => 'CGY',
            'Vancouver Canucks' => 'VAN',
            'Winnipeg Jets' => 'WPG',
            'Colorado Avalanche' => 'COL',
            'Dallas Stars' => 'DAL',
            'Minnesota Wild' => 'MIN',
            'Nashville Predators' => 'NSH',
            'St. Louis Blues' => 'STL',
            'Arizona Coyotes' => 'ARI',
            'Utah Hockey Club' => 'UTA',
            'Los Angeles Kings' => 'LAK',
            'San Jose Sharks' => 'SJ',
            'Anaheim Ducks' => 'ANA',
            'Vegas Golden Knights' => 'VGK',
            'Seattle Kraken' => 'SEA',
            'Columbus Blue Jackets' => 'CBJ',
        ];

        return $abbreviations[$teamName] ?? null;
    }

    /**
     * Match parsed data to an NHL game
     */
    public function matchToGame(array $parsed): ?array
    {
        // Method 1: Exact date + team match
        if ($parsed['date'] && $parsed['away_team'] && $parsed['home_team']) {
            $game = NhlGame::where('date', $parsed['date'])
                ->where(function($q) use ($parsed) {
                    $q->where(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['away_team'])
                           ->where('home_team', $parsed['home_team']);
                    })->orWhere(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['home_team'])
                           ->where('home_team', $parsed['away_team']);
                    });
                })
                ->first();

            if ($game) {
                return [
                    'game_id' => $game->id,
                    'confidence' => 100,
                    'method' => 'exact',
                ];
            }
        }

        // Method 2: Date range (±3 days) + team match
        if ($parsed['date'] && $parsed['away_team'] && $parsed['home_team']) {
            $date = \DateTime::createFromFormat('Y-m-d', $parsed['date']);
            $dateFrom = clone $date;
            $dateFrom->modify('-3 days');
            $dateTo = clone $date;
            $dateTo->modify('+3 days');

            $game = NhlGame::whereBetween('date', [$dateFrom->format('Y-m-d'), $dateTo->format('Y-m-d')])
                ->where(function($q) use ($parsed) {
                    $q->where(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['away_team'])
                           ->where('home_team', $parsed['home_team']);
                    })->orWhere(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['home_team'])
                           ->where('home_team', $parsed['away_team']);
                    });
                })
                ->first();

            if ($game) {
                // Calculate confidence based on date difference
                $gameDate = \DateTime::createFromFormat('Y-m-d', $game->date->format('Y-m-d'));
                $diff = abs($date->diff($gameDate)->days);
                $confidence = max(70, 100 - ($diff * 10));

                return [
                    'game_id' => $game->id,
                    'confidence' => $confidence,
                    'method' => 'date_range',
                ];
            }
        }

        // Method 3: Team-only match (lower confidence)
        if ($parsed['away_team'] && $parsed['home_team']) {
            $game = NhlGame::where(function($q) use ($parsed) {
                $q->where(function($qq) use ($parsed) {
                    $qq->where('away_team', $parsed['away_team'])
                       ->where('home_team', $parsed['home_team']);
                })->orWhere(function($qq) use ($parsed) {
                    $qq->where('away_team', $parsed['home_team'])
                       ->where('home_team', $parsed['away_team']);
                });
            })
            ->orderBy('date', 'desc')
            ->first();

            if ($game) {
                return [
                    'game_id' => $game->id,
                    'confidence' => 50,
                    'method' => 'team_only',
                ];
            }
        }

        return null;
    }

    /**
     * Find potential matches for manual selection
     */
    public function findPotentialMatches(array $parsed, int $limit = 20): array
    {
        $matches = [];

        // If we have a date, search around it
        if ($parsed['date']) {
            $date = \DateTime::createFromFormat('Y-m-d', $parsed['date']);
            $dateFrom = clone $date;
            $dateFrom->modify('-7 days');
            $dateTo = clone $date;
            $dateTo->modify('+7 days');

            $query = NhlGame::whereBetween('date', [$dateFrom->format('Y-m-d'), $dateTo->format('Y-m-d')]);

            if ($parsed['away_team'] && $parsed['home_team']) {
                $query->where(function($q) use ($parsed) {
                    $q->where(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['away_team'])
                           ->where('home_team', $parsed['home_team']);
                    })->orWhere(function($qq) use ($parsed) {
                        $qq->where('away_team', $parsed['home_team'])
                           ->where('home_team', $parsed['away_team']);
                    });
                });
            }

            $matches = $query->orderBy('date', 'desc')->limit($limit)->get();
        } elseif ($parsed['away_team'] && $parsed['home_team']) {
            // Just team match
            $matches = NhlGame::where(function($q) use ($parsed) {
                $q->where(function($qq) use ($parsed) {
                    $qq->where('away_team', $parsed['away_team'])
                       ->where('home_team', $parsed['home_team']);
                })->orWhere(function($qq) use ($parsed) {
                    $qq->where('away_team', $parsed['home_team'])
                       ->where('home_team', $parsed['away_team']);
                });
            })
            ->orderBy('date', 'desc')
            ->limit($limit)
            ->get();
        }

        return $matches->toArray();
    }

    /**
     * Load team names from database
     */
    private function loadTeamNames(): void
    {
        // Get all unique team names from NHL games
        $awayTeams = NhlGame::select('away_team')->distinct()->pluck('away_team');
        $homeTeams = NhlGame::select('home_team')->distinct()->pluck('home_team');
        
        $this->teamNames = $awayTeams->merge($homeTeams)->unique()->sort()->values()->toArray();
        $this->teamNamesLoaded = true;
    }
}


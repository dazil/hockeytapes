<?php

namespace App\Console\Commands;

use App\Models\NhlGame;
use App\Models\Recording;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportRecordingsCommand extends Command
{
    protected $signature = 'import:recordings {file}';
    protected $description = 'Import recordings from CSV file and match to NHL games';

    private array $teamNames = [];

    public function handle()
    {
        $file = $this->argument('file');
        
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return 1;
        }

        $this->info("Starting recording import from {$file}...");
        
        // Load all team names for matching
        $this->loadTeamNames();
        
        $handle = fopen($file, 'r');
        if (!$handle) {
            $this->error("Could not open file: {$file}");
            return 1;
        }

        // Skip header if present
        $header = fgetcsv($handle);
        
        $imported = 0;
        $matched = 0;
        $unmatched = 0;
        
        // Count total lines for progress bar
        $lineCount = 0;
        $tempHandle = fopen($file, 'r');
        while (fgets($tempHandle) !== false) $lineCount++;
        fclose($tempHandle);
        $totalLines = max(0, $lineCount - 1); // Subtract header if present
        
        $bar = $this->output->createProgressBar($totalLines);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s%/%estimated:-6s% %memory:6s%');

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2) {
                continue;
            }

            $filename = $row[0];
            $filePath = $row[1] ?? $filename;

            // Parse filename
            $parsed = $this->parseFilename($filename);

            // Create recording
            $recording = Recording::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'parsed_date' => $parsed['date'],
                'parsed_away_team' => $parsed['away_team'],
                'parsed_home_team' => $parsed['home_team'],
            ]);

            // Try to match to a game
            $match = $this->matchToGame($recording);
            
            if ($match) {
                $recording->update([
                    'nhl_game_id' => $match['game_id'],
                    'match_confidence' => $match['confidence'],
                    'match_method' => $match['method'],
                ]);
                $matched++;
            } else {
                $unmatched++;
            }

            $imported++;
            $bar->advance();
        }

        fclose($handle);
        $bar->finish();
        $this->newLine(2);
        
        $this->info("Import complete!");
        $this->info("Recordings imported: {$imported}");
        $this->info("Matched: {$matched}");
        $this->info("Unmatched: {$unmatched}");
        
        return 0;
    }

    private function parseFilename(string $filename): array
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

    private function matchToGame(Recording $recording): ?array
    {
        // Method 1: Exact date + team match
        if ($recording->parsed_date && $recording->parsed_away_team && $recording->parsed_home_team) {
            $game = NhlGame::where('date', $recording->parsed_date)
                ->where(function($q) use ($recording) {
                    $q->where(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_away_team)
                           ->where('home_team', $recording->parsed_home_team);
                    })->orWhere(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_home_team)
                           ->where('home_team', $recording->parsed_away_team);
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
        if ($recording->parsed_date && $recording->parsed_away_team && $recording->parsed_home_team) {
            $date = \DateTime::createFromFormat('Y-m-d', $recording->parsed_date);
            $dateFrom = clone $date;
            $dateFrom->modify('-3 days');
            $dateTo = clone $date;
            $dateTo->modify('+3 days');

            $game = NhlGame::whereBetween('date', [$dateFrom->format('Y-m-d'), $dateTo->format('Y-m-d')])
                ->where(function($q) use ($recording) {
                    $q->where(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_away_team)
                           ->where('home_team', $recording->parsed_home_team);
                    })->orWhere(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_home_team)
                           ->where('home_team', $recording->parsed_away_team);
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
        if ($recording->parsed_away_team && $recording->parsed_home_team) {
            $game = NhlGame::where(function($q) use ($recording) {
                $q->where(function($qq) use ($recording) {
                    $qq->where('away_team', $recording->parsed_away_team)
                       ->where('home_team', $recording->parsed_home_team);
                })->orWhere(function($qq) use ($recording) {
                    $qq->where('away_team', $recording->parsed_home_team)
                       ->where('home_team', $recording->parsed_away_team);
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

    private function loadTeamNames()
    {
        // Get all unique team names from NHL games
        $awayTeams = NhlGame::select('away_team')->distinct()->pluck('away_team');
        $homeTeams = NhlGame::select('home_team')->distinct()->pluck('home_team');
        
        $this->teamNames = $awayTeams->merge($homeTeams)->unique()->sort()->values()->toArray();
    }
}


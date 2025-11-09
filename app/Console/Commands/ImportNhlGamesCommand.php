<?php

namespace App\Console\Commands;

use App\Models\NhlGame;
use App\Models\Team;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportNhlGamesCommand extends Command
{
    protected $signature = 'import:nhl-games {file=nhlgamedata.csv} {--fresh : Clear existing data before importing}';
    protected $description = 'Import NHL games from CSV file';

    private array $teamNormalizations = [];

    public function handle()
    {
        // Increase memory limit for large imports
        ini_set('memory_limit', '512M');
        
        $file = $this->argument('file');
        
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return 1;
        }

        $this->info("Starting import from {$file}...");
        
        // Clear existing data if --fresh flag is set
        if ($this->option('fresh')) {
            $this->info("Clearing existing data...");
            // Disable foreign key checks temporarily
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('recordings')->truncate();
            DB::table('nhl_games')->truncate();
            DB::table('teams')->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->info("Existing data cleared.");
        }
        
        // Initialize team normalizations
        $this->initializeTeamNormalizations();
        
        $handle = fopen($file, 'r');
        if (!$handle) {
            $this->error("Could not open file: {$file}");
            return 1;
        }

        // Skip header
        $header = fgetcsv($handle);
        
        $batchSize = 500; // Reduced batch size
        $batch = [];
        $total = 0;
        $imported = 0;
        $skipped = 0;
        
        // Count total lines first for progress bar
        $lineCount = 0;
        $tempHandle = fopen($file, 'r');
        while (fgets($tempHandle) !== false) $lineCount++;
        fclose($tempHandle);
        $totalLines = max(0, $lineCount - 1); // Subtract header
        
        $bar = $this->output->createProgressBar($totalLines);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s%/%estimated:-6s% %memory:6s%');

        while (($row = fgetcsv($handle)) !== false) {
            $total++;
            
            if (count($row) < 10) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $gameData = $this->parseRow($row);
            
            if (!$gameData) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $batch[] = $gameData;
            
            if (count($batch) >= $batchSize) {
                $imported += $this->insertBatch($batch);
                $batch = []; // Clear batch to free memory
            }
            
            $bar->advance();
        }

        // Insert remaining batch
        if (!empty($batch)) {
            $imported += $this->insertBatch($batch);
        }

        fclose($handle);
        $bar->finish();
        $this->newLine(2);
        
        $this->info("Import complete!");
        $this->info("Total rows processed: {$total}");
        $this->info("Games imported: {$imported}");
        $this->info("Rows skipped: {$skipped}");
        
        // Populate teams table
        $this->info("Populating teams table...");
        $this->populateTeamsTable();
        
        return 0;
    }

    private function parseRow(array $row): ?array
    {
        try {
            $date = \DateTime::createFromFormat('Y-m-d', $row[0]);
            if (!$date) {
                return null;
            }

            $time = !empty($row[1]) ? $this->convertTimeFormat($row[1]) : null;
            $awayTeam = $this->normalizeTeamName($row[2]);
            $awayGoals = (int) floatval($row[3]);
            $homeTeam = $this->normalizeTeamName($row[4]);
            $homeGoals = (int) floatval($row[5]);
            $result = !empty($row[6]) ? $row[6] : 'Full Time';
            // Normalize result types
            if (stripos($result, 'Overtime') !== false || stripos($result, 'OT') !== false) {
                $result = 'Overtime';
            } elseif (stripos($result, 'Shootout') !== false) {
                $result = 'Shootout';
            } elseif (empty($result) || $result === 'Full Time') {
                $result = 'Full Time';
            }
            $attendance = !empty($row[7]) ? (int) $row[7] : null;
            $length = !empty($row[8]) ? (int) $row[8] : null;
            $type = $row[9] ?? 'Regular Season';

            // Calculate season
            $year = (int) $date->format('Y');
            $month = (int) $date->format('m');
            $season = ($month < 10) ? ($year - 1) . '-' . substr($year, 2) : $year . '-' . substr($year + 1, 2);

            return [
                'date' => $date->format('Y-m-d'),
                'time' => $time,
                'away_team' => $awayTeam,
                'away_goals' => $awayGoals,
                'home_team' => $homeTeam,
                'home_goals' => $homeGoals,
                'result' => $result,
                'attendance' => $attendance,
                'length' => $length,
                'type' => $type,
                'season' => $season,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    private function normalizeTeamName(string $teamName): string
    {
        // Check if we have a normalization mapping
        if (isset($this->teamNormalizations[$teamName])) {
            return $this->teamNormalizations[$teamName];
        }

        // Store the team name as-is for now
        // In a real implementation, you'd have a mapping of historical names
        return trim($teamName);
    }

    private function convertTimeFormat(string $timeStr): ?string
    {
        $timeStr = trim($timeStr);
        if (empty($timeStr)) {
            return null;
        }

        // If already in HH:MM:SS format, return as-is
        if (preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $timeStr)) {
            return $timeStr;
        }

        // Try to parse formats like "10:00 PM", "7:30 PM", "12:30 PM", etc.
        if (preg_match('/(\d{1,2}):(\d{2})\s*(AM|PM)/i', $timeStr, $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];
            $ampm = strtoupper($matches[3]);

            // Convert to 24-hour format
            if ($ampm === 'PM' && $hour != 12) {
                $hour += 12;
            } elseif ($ampm === 'AM' && $hour == 12) {
                $hour = 0;
            }

            return sprintf('%02d:%02d:00', $hour, $minute);
        }

        // If we can't parse it, return null
        return null;
    }

    private function initializeTeamNormalizations()
    {
        // Common team name variations and historical names
        $this->teamNormalizations = [
            'Toronto Arenas' => 'Toronto Maple Leafs',
            'Toronto St. Patricks' => 'Toronto Maple Leafs',
            'Quebec Athletic Club/Bulldogs' => 'Quebec Bulldogs',
            'Montreal Wanderers' => 'Montreal Wanderers',
            // Add more as needed
        ];
    }

    private function insertBatch(array $batch): int
    {
        try {
            if (empty($batch)) {
                return 0;
            }
            
            // Use chunked inserts to avoid memory issues
            $chunkSize = 100;
            $inserted = 0;
            
            foreach (array_chunk($batch, $chunkSize) as $chunk) {
                // Use raw SQL for better memory efficiency
                $values = [];
                $placeholders = [];
                
                foreach ($chunk as $game) {
                    $placeholders[] = '(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
                    $values[] = $game['date'];
                    $values[] = $game['time'];
                    $values[] = $game['away_team'];
                    $values[] = $game['away_goals'];
                    $values[] = $game['home_team'];
                    $values[] = $game['home_goals'];
                    $values[] = $game['result'];
                    $values[] = $game['attendance'];
                    $values[] = $game['length'];
                    $values[] = $game['type'];
                    $values[] = $game['season'];
                    $values[] = $game['created_at'];
                    $values[] = $game['updated_at'];
                }
                
                $sql = "INSERT INTO nhl_games (date, time, away_team, away_goals, home_team, home_goals, result, attendance, length, type, season, created_at, updated_at) VALUES " . implode(', ', $placeholders);
                
                DB::statement($sql, $values);
                $inserted += count($chunk);
                
                // Clear variables to free memory
                unset($values, $placeholders, $chunk);
            }
            
            return $inserted;
        } catch (\Exception $e) {
            $this->warn("Error inserting batch: " . $e->getMessage());
            return 0;
        }
    }

    private function populateTeamsTable(): void
    {
        // Get all unique team names from NHL games
        $awayTeams = NhlGame::select('away_team')->distinct()->pluck('away_team');
        $homeTeams = NhlGame::select('home_team')->distinct()->pluck('home_team');
        $allTeams = $awayTeams->merge($homeTeams)->unique()->sort()->values();
        
        $inserted = 0;
        foreach ($allTeams as $teamName) {
            if (empty(trim($teamName))) {
                continue;
            }
            
            Team::firstOrCreate(
                ['name' => trim($teamName)],
                ['aliases' => []]
            );
            $inserted++;
        }
        
        $this->info("Teams populated: {$inserted}");
    }
}


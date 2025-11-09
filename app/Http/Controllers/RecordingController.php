<?php

namespace App\Http\Controllers;

use App\Models\Recording;
use App\Models\NhlGame;
use App\Services\RecordingImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RecordingController extends Controller
{
    public function index(Request $request)
    {
        $query = Recording::query();

        // Filter by match status
        if ($request->filled('status')) {
            if ($request->get('status') == 'matched') {
                $query->whereNotNull('nhl_game_id');
            } elseif ($request->get('status') == 'unmatched') {
                $query->whereNull('nhl_game_id');
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('filename', 'like', "%{$search}%")
                  ->orWhere('parsed_away_team', 'like', "%{$search}%")
                  ->orWhere('parsed_home_team', 'like', "%{$search}%");
            });
        }

        $recordings = $query->with('nhlGame')->orderBy('created_at', 'desc')->paginate(50)->withQueryString();

        $matchedCount = Recording::whereNotNull('nhl_game_id')->count();
        $unmatchedCount = Recording::whereNull('nhl_game_id')->count();

        return view('recordings.index', compact('recordings', 'matchedCount', 'unmatchedCount'));
    }

    public function show($id)
    {
        $recording = Recording::with('nhlGame')->findOrFail($id);
        
        // Get potential matches if not matched
        $potentialMatches = [];
        if (!$recording->nhl_game_id) {
            $potentialMatches = $this->findPotentialMatches($recording);
        }

        return view('recordings.show', compact('recording', 'potentialMatches'));
    }

    public function match(Request $request, $id)
    {
        $recording = Recording::findOrFail($id);
        $gameId = $request->input('game_id');

        if (!$gameId) {
            return redirect()->back()->with('error', 'Please select a game to match.');
        }

        $game = NhlGame::findOrFail($gameId);

        $recording->update([
            'nhl_game_id' => $gameId,
            'match_method' => 'manual',
            'match_confidence' => 100,
        ]);

        return redirect()->route('recordings.show', $recording->id)
            ->with('success', 'Recording matched successfully!');
    }

    public function unmatch($id)
    {
        $recording = Recording::findOrFail($id);

        $recording->update([
            'nhl_game_id' => null,
            'match_method' => null,
            'match_confidence' => null,
        ]);

        return redirect()->route('recordings.show', $recording->id)
            ->with('success', 'Match removed successfully!');
    }

    private function findPotentialMatches(Recording $recording): array
    {
        $matches = [];

        // If we have a date, search around it
        if ($recording->parsed_date) {
            $date = \DateTime::createFromFormat('Y-m-d', $recording->parsed_date);
            $dateFrom = clone $date;
            $dateFrom->modify('-7 days');
            $dateTo = clone $date;
            $dateTo->modify('+7 days');

            $query = NhlGame::whereBetween('date', [$dateFrom->format('Y-m-d'), $dateTo->format('Y-m-d')]);

            if ($recording->parsed_away_team && $recording->parsed_home_team) {
                $query->where(function($q) use ($recording) {
                    $q->where(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_away_team)
                           ->where('home_team', $recording->parsed_home_team);
                    })->orWhere(function($qq) use ($recording) {
                        $qq->where('away_team', $recording->parsed_home_team)
                           ->where('home_team', $recording->parsed_away_team);
                    });
                });
            }

            $matches = $query->orderBy('date', 'desc')->limit(20)->get();
        } elseif ($recording->parsed_away_team && $recording->parsed_home_team) {
            // Just team match
            $matches = NhlGame::where(function($q) use ($recording) {
                $q->where(function($qq) use ($recording) {
                    $qq->where('away_team', $recording->parsed_away_team)
                       ->where('home_team', $recording->parsed_home_team);
                })->orWhere(function($qq) use ($recording) {
                    $qq->where('away_team', $recording->parsed_home_team)
                       ->where('home_team', $recording->parsed_away_team);
                });
            })
            ->orderBy('date', 'desc')
            ->limit(20)
            ->get();
        }

        return $matches->toArray();
    }

    public function showImport()
    {
        return view('recordings.import');
    }

    public function previewImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
        ]);

        $file = $request->file('csv_file');
        $service = new RecordingImportService();
        
        $previewData = [];
        $errors = [];
        $lineNumber = 1;

        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->back()->with('error', 'Could not read CSV file.');
        }

        // Skip header
        $header = fgetcsv($handle);
        $lineNumber++;

        // Validate header
        if (!$header || count($header) < 2) {
            fclose($handle);
            return redirect()->back()->with('error', 'Invalid CSV format. Expected at least 2 columns: filename, path');
        }

        $maxPreview = 100; // Limit preview to 100 rows
        $rowCount = 0;

        while (($row = fgetcsv($handle)) !== false && $rowCount < $maxPreview) {
            $lineNumber++;
            
            if (count($row) < 2) {
                $errors[] = "Line {$lineNumber}: Row must have at least 2 columns (filename, path)";
                continue;
            }

            try {
                $parsed = $service->parseRow($row);
                
                // Get game details if matched
                $game = null;
                if ($parsed['match']) {
                    $game = NhlGame::find($parsed['match']['game_id']);
                }

                $previewData[] = [
                    'row_index' => $rowCount,
                    'filename' => $parsed['filename'],
                    'file_path' => $parsed['file_path'],
                    'parsed_date' => $parsed['parsed']['date'],
                    'parsed_away_team' => $parsed['parsed']['away_team'],
                    'parsed_home_team' => $parsed['parsed']['home_team'],
                    'match' => $parsed['match'],
                    'game' => $game,
                    'potential_matches' => $parsed['potential_matches'],
                ];
                
                $rowCount++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNumber}: " . $e->getMessage();
            }
        }

        fclose($handle);

        // Store preview data in session for processing
        Session::put('import_preview_data', $previewData);
        Session::put('import_csv_path', $file->store('imports', 'local'));

        return view('recordings.import-preview', [
            'previewData' => $previewData,
            'errors' => $errors,
            'totalRows' => $rowCount,
        ]);
    }

    public function processImport(Request $request)
    {
        $previewData = Session::get('import_preview_data');
        
        if (!$previewData) {
            return redirect()->route('recordings.import')
                ->with('error', 'No preview data found. Please upload the CSV again.');
        }

        $matches = $request->input('matches', []);
        $skipRows = $request->input('skip_rows', []);
        
        // Ensure skipRows is an array
        if (!is_array($skipRows)) {
            $skipRows = [];
        }
        
        // Convert skip_rows values to integers
        $skipRows = array_map('intval', $skipRows);

        $imported = 0;
        $matched = 0;
        $unmatched = 0;
        $skipped = 0;
        $errors = [];

        foreach ($previewData as $index => $data) {
            // Skip if marked to skip
            if (in_array($index, $skipRows)) {
                $skipped++;
                continue;
            }

            try {
                // Get manual match override if provided
                $gameId = $matches[$index] ?? null;
                
                // If no manual match, use auto-match
                if (!$gameId && isset($data['match']['game_id'])) {
                    $gameId = $data['match']['game_id'];
                }

                // Normalize path for storage
                $normalizedPath = \App\Services\PathNormalizer::normalizeForStorage($data['file_path']);
                
                // Check if recording already exists (compare normalized paths)
                // Query the raw column value directly
                $existing = Recording::where('file_path', $normalizedPath)->first();
                
                if ($existing) {
                    // Update existing recording
                    $updateData = [
                        'filename' => $data['filename'],
                        'file_path' => $normalizedPath, // Use normalized path
                        'parsed_date' => $data['parsed_date'],
                        'parsed_away_team' => $data['parsed_away_team'],
                        'parsed_home_team' => $data['parsed_home_team'],
                    ];

                    if ($gameId) {
                        $game = NhlGame::find($gameId);
                        if ($game) {
                            $updateData['nhl_game_id'] = $gameId;
                            $updateData['match_method'] = isset($matches[$index]) ? 'manual' : ($data['match']['method'] ?? 'manual');
                            $updateData['match_confidence'] = isset($matches[$index]) ? 100 : ($data['match']['confidence'] ?? 100);
                            $matched++;
                        }
                    } else {
                        $updateData['nhl_game_id'] = null;
                        $updateData['match_method'] = null;
                        $updateData['match_confidence'] = null;
                        $unmatched++;
                    }

                    $existing->update($updateData);
                    $imported++;
                } else {
                    // Create new recording
                    $recordingData = [
                        'filename' => $data['filename'],
                        'file_path' => $normalizedPath, // Use normalized path
                        'parsed_date' => $data['parsed_date'],
                        'parsed_away_team' => $data['parsed_away_team'],
                        'parsed_home_team' => $data['parsed_home_team'],
                    ];

                    if ($gameId) {
                        $game = NhlGame::find($gameId);
                        if ($game) {
                            $recordingData['nhl_game_id'] = $gameId;
                            $recordingData['match_method'] = isset($matches[$index]) ? 'manual' : ($data['match']['method'] ?? 'manual');
                            $recordingData['match_confidence'] = isset($matches[$index]) ? 100 : ($data['match']['confidence'] ?? 100);
                            $matched++;
                        } else {
                            $unmatched++;
                        }
                    } else {
                        $unmatched++;
                    }

                    Recording::create($recordingData);
                    $imported++;
                }
            } catch (\Exception $e) {
                $errors[] = "Row " . ($index + 1) . " ({$data['filename']}): " . $e->getMessage();
            }
        }

        // Clear session data
        Session::forget('import_preview_data');
        Session::forget('import_csv_path');

        $message = "Import complete! Imported: {$imported}, Matched: {$matched}, Unmatched: {$unmatched}, Skipped: {$skipped}";
        if (count($errors) > 0) {
            $message .= ". Errors: " . count($errors);
        }

        return redirect()->route('recordings.index')
            ->with('success', $message)
            ->with('import_errors', $errors);
    }
}


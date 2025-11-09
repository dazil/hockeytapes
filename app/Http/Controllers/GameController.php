<?php

namespace App\Http\Controllers;

use App\Models\NhlGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = NhlGame::query();

        // Filter by teams (up to 2 teams)
        // Support both 'teams' array and legacy 'team' parameter
        $selectedTeams = [];
        if ($request->filled('teams')) {
            $selectedTeams = $request->get('teams');
            $selectedTeams = is_array($selectedTeams) ? $selectedTeams : [$selectedTeams];
        } elseif ($request->filled('team')) {
            // Backward compatibility with old 'team' parameter
            $selectedTeams = [$request->get('team')];
        }
        
        if (!empty($selectedTeams)) {
            // Ensure we only use up to 2 teams
            $selectedTeams = array_slice($selectedTeams, 0, 2);
            $selectedTeams = array_filter($selectedTeams); // Remove empty values
            
            if (!empty($selectedTeams)) {
                if (count($selectedTeams) === 2) {
                    // If 2 teams selected: find games where they play each other
                    $team1 = $selectedTeams[0];
                    $team2 = $selectedTeams[1];
                    $query->where(function($q) use ($team1, $team2) {
                        $q->where(function($subQ) use ($team1, $team2) {
                            // Team1 away, Team2 home
                            $subQ->where('away_team', $team1)
                                 ->where('home_team', $team2);
                        })->orWhere(function($subQ) use ($team1, $team2) {
                            // Team2 away, Team1 home
                            $subQ->where('away_team', $team2)
                                 ->where('home_team', $team1);
                        });
                    });
                } else {
                    // If 1 team selected: find games where that team plays (away or home)
                    $team = $selectedTeams[0];
                    $query->where(function($q) use ($team) {
                        $q->where('away_team', $team)
                          ->orWhere('home_team', $team);
                    });
                }
            }
        }

        // Filter by season
        if ($request->filled('season')) {
            $query->where('season', $request->get('season'));
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->get('date_to'));
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'date');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Validate sort_by to prevent SQL injection
        $allowedSortFields = ['date', 'away_team', 'home_team', 'away_goals', 'home_goals', 'season', 'type', 'attendance'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'date';
        }
        
        // Validate sort_order
        $sortOrder = strtolower($sortOrder) === 'asc' ? 'asc' : 'desc';
        
        $query->orderBy($sortBy, $sortOrder);
        
        // Secondary sort by date if not primary sort
        if ($sortBy !== 'date') {
            $query->orderBy('date', 'desc');
        } elseif ($sortBy === 'date') {
            // If sorting by date, also sort by time
            $query->orderBy('time', $sortOrder);
        }

        $games = $query->paginate(50)->withQueryString();

        // Get unique teams for filter dropdown
        $teams = NhlGame::select('away_team as team')
            ->union(NhlGame::select('home_team as team'))
            ->distinct()
            ->orderBy('team')
            ->pluck('team')
            ->unique()
            ->sort()
            ->values();

        // Get unique seasons for filter dropdown
        $seasons = NhlGame::select('season')
            ->distinct()
            ->whereNotNull('season')
            ->orderBy('season', 'desc')
            ->pluck('season')
            ->unique()
            ->values();

        return view('games.index', compact('games', 'teams', 'seasons'));
    }

    public function show($id)
    {
        $game = NhlGame::findOrFail($id);
        $recordings = $game->recordings()->get();

        return view('games.show', compact('game', 'recordings'));
    }

    public function edit($id)
    {
        $game = NhlGame::findOrFail($id);
        
        // Get unique teams for dropdown
        $teams = NhlGame::select('away_team as team')
            ->union(NhlGame::select('home_team as team'))
            ->distinct()
            ->orderBy('team')
            ->pluck('team')
            ->unique()
            ->sort()
            ->values();

        return view('games.edit', compact('game', 'teams'));
    }

    public function update(Request $request, $id)
    {
        $game = NhlGame::findOrFail($id);

        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'nullable|date_format:H:i',
            'away_team' => 'required|string|max:255',
            'away_goals' => 'required|integer|min:0',
            'home_team' => 'required|string|max:255',
            'home_goals' => 'required|integer|min:0',
            'result' => 'required|string|max:255',
            'attendance' => 'nullable|integer|min:0',
            'length' => 'nullable|integer|min:0',
            'type' => 'required|in:Regular Season,Playoff',
            'season' => 'nullable|string|max:255',
        ]);

        // Convert empty time string to null
        if (empty($validated['time'])) {
            $validated['time'] = null;
        }

        $game->update($validated);

        return redirect()->route('games.show', $game->id)
            ->with('success', 'Game updated successfully!');
    }

    public function dashboard()
    {
        $totalGames = NhlGame::count();
        $totalRecordings = \App\Models\Recording::count();
        $matchedRecordings = \App\Models\Recording::whereNotNull('nhl_game_id')->count();
        $unmatchedRecordings = \App\Models\Recording::whereNull('nhl_game_id')->count();

        // Games by season
        $gamesBySeason = NhlGame::select('season', DB::raw('count(*) as count'))
            ->whereNotNull('season')
            ->groupBy('season')
            ->orderBy('season', 'desc')
            ->limit(20)
            ->get();

        // Games by type
        $gamesByType = NhlGame::select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->get();

        // Recordings by team (top 10)
        $recordingsByTeam = \App\Models\Recording::select('parsed_away_team as team', DB::raw('count(*) as count'))
            ->whereNotNull('parsed_away_team')
            ->groupBy('parsed_away_team')
            ->union(
                \App\Models\Recording::select('parsed_home_team as team', DB::raw('count(*) as count'))
                    ->whereNotNull('parsed_home_team')
                    ->groupBy('parsed_home_team')
            )
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalGames',
            'totalRecordings',
            'matchedRecordings',
            'unmatchedRecordings',
            'gamesBySeason',
            'gamesByType',
            'recordingsByTeam'
        ));
    }
}


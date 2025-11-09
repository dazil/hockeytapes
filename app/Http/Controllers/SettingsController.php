<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NhlGame;
use App\Models\Recording;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Services\PathNormalizer;

class SettingsController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalGames = NhlGame::count();
        $totalRecordings = Recording::count();
        $matchedRecordings = Recording::whereNotNull('nhl_game_id')->count();
        $unmatchedRecordings = Recording::whereNull('nhl_game_id')->count();
        
        // Database size info
        $dbSize = $this->getDatabaseSize();
        
        // Recent activity
        $recentGames = NhlGame::orderBy('created_at', 'desc')->limit(5)->get();
        $recentRecordings = Recording::orderBy('created_at', 'desc')->limit(5)->get();
        
        // Get recording path prefix
        $recordingPathPrefix = PathNormalizer::getPrefix();
        
        return view('settings.index', compact(
            'totalGames',
            'totalRecordings',
            'matchedRecordings',
            'unmatchedRecordings',
            'dbSize',
            'recentGames',
            'recentRecordings',
            'recordingPathPrefix'
        ));
    }
    
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            return redirect()->route('settings.index')->with('success', 'Cache cleared successfully!');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }
    
    public function optimizeDatabase()
    {
        try {
            DB::statement('OPTIMIZE TABLE nhl_games');
            DB::statement('OPTIMIZE TABLE recordings');
            return redirect()->route('settings.index')->with('success', 'Database optimized successfully!');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')->with('error', 'Failed to optimize database: ' . $e->getMessage());
        }
    }
    
    public function updateRecordingPathPrefix(Request $request)
    {
        $request->validate([
            'recording_path_prefix' => 'nullable|string|max:500',
        ]);

        try {
            PathNormalizer::setPrefix($request->input('recording_path_prefix', ''));
            return redirect()->route('settings.index')->with('success', 'Recording path prefix updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')->with('error', 'Failed to update recording path prefix: ' . $e->getMessage());
        }
    }
    
    private function getDatabaseSize()
    {
        try {
            $result = DB::select("
                SELECT 
                    table_name AS 'Table',
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
                FROM information_schema.TABLES
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC
            ");
            return $result;
        } catch (\Exception $e) {
            return [];
        }
    }
}


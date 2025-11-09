<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\RecordingController;
use App\Http\Controllers\SettingsController;

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{id}', [GameController::class, 'show'])->name('games.show');
Route::get('/games/{id}/edit', [GameController::class, 'edit'])->name('games.edit');
Route::put('/games/{id}', [GameController::class, 'update'])->name('games.update');
Route::get('/recordings', [RecordingController::class, 'index'])->name('recordings.index');
Route::get('/recordings/import', [RecordingController::class, 'showImport'])->name('recordings.import');
Route::post('/recordings/import/preview', [RecordingController::class, 'previewImport'])->name('recordings.import.preview');
Route::post('/recordings/import/process', [RecordingController::class, 'processImport'])->name('recordings.import.process');
Route::get('/recordings/{id}', [RecordingController::class, 'show'])->name('recordings.show');
Route::post('/recordings/{id}/match', [RecordingController::class, 'match'])->name('recordings.match');
Route::post('/recordings/{id}/unmatch', [RecordingController::class, 'unmatch'])->name('recordings.unmatch');
Route::get('/dashboard', [GameController::class, 'dashboard'])->name('dashboard');
Route::get('/', [GameController::class, 'dashboard'])->name('home');

// Settings routes
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
Route::post('/settings/optimize-database', [SettingsController::class, 'optimizeDatabase'])->name('settings.optimize-database');
Route::post('/settings/recording-path-prefix', [SettingsController::class, 'updateRecordingPathPrefix'])->name('settings.update-recording-path-prefix');
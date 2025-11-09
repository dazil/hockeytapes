@extends('layouts.app')

@section('title', 'Settings - HockeyTapes')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="bi bi-gear"></i> Settings</h1>
        <p class="text-muted">Manage application settings and administration</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Statistics Card -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 rounded p-2">
                                    <i class="bi bi-calendar-event text-primary fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Total Games</h6>
                                <p class="text-muted mb-0 fs-4">{{ number_format($totalGames) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded p-2">
                                    <i class="bi bi-camera-video text-info fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Total Recordings</h6>
                                <p class="text-muted mb-0 fs-4">{{ number_format($totalRecordings) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded p-2">
                                    <i class="bi bi-check-circle text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Matched</h6>
                                <p class="text-muted mb-0 fs-4">{{ number_format($matchedRecordings) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded p-2">
                                    <i class="bi bi-exclamation-circle text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Unmatched</h6>
                                <p class="text-muted mb-0 fs-4">{{ number_format($unmatchedRecordings) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Information -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-database"></i> Database Information</h5>
            </div>
            <div class="card-body">
                @if(count($dbSize) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th class="text-end">Size (MB)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dbSize as $table)
                                    <tr>
                                        <td>{{ $table->Table }}</td>
                                        <td class="text-end">{{ $table->{'Size (MB)'} }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Database size information unavailable</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-folder"></i> Recording Path Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.update-recording-path-prefix') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="recording_path_prefix" class="form-label">Recording Path Prefix</label>
                        <input type="text" 
                               class="form-control @error('recording_path_prefix') is-invalid @enderror" 
                               id="recording_path_prefix" 
                               name="recording_path_prefix" 
                               value="{{ old('recording_path_prefix', $recordingPathPrefix) }}"
                               placeholder="e.g., C:\Recordings\ or /media/recordings/">
                        <div class="form-text">
                            <strong>Purpose:</strong> This prefix will be stripped from paths when storing recordings, and prepended when displaying them.<br>
                            <strong>Examples:</strong><br>
                            • Windows: <code>C:\Recordings\</code> or <code>D:\Hockey\</code><br>
                            • Linux/Mac: <code>/media/recordings/</code> or <code>/Users/username/Videos/</code><br>
                            <strong>Note:</strong> Paths are stored without this prefix and without drive letters for cross-platform compatibility.
                        </div>
                        @error('recording_path_prefix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Path Prefix
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-tools"></i> Maintenance Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('settings.clear-cache') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-trash"></i> Clear Cache
                        </button>
                    </form>
                    <form method="POST" action="{{ route('settings.optimize-database') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-success w-100" onclick="return confirm('Are you sure you want to optimize the database?')">
                            <i class="bi bi-speedometer2"></i> Optimize Database
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Recent Games</h6>
                        <ul class="list-unstyled mb-3">
                            @forelse($recentGames as $game)
                                <li class="mb-2">
                                    <small>
                                        <a href="{{ route('games.show', $game->id) }}">
                                            {{ $game->away_team }} @ {{ $game->home_team }}
                                        </a>
                                        <span class="text-muted">- {{ $game->date->format('M d, Y') }}</span>
                                    </small>
                                </li>
                            @empty
                                <li class="text-muted"><small>No recent games</small></li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Recent Recordings</h6>
                        <ul class="list-unstyled">
                            @forelse($recentRecordings as $recording)
                                <li class="mb-2">
                                    <small>
                                        <a href="{{ route('recordings.show', $recording->id) }}">
                                            {{ $recording->filename }}
                                        </a>
                                        <span class="text-muted">- {{ $recording->created_at->format('M d, Y') }}</span>
                                    </small>
                                </li>
                            @empty
                                <li class="text-muted"><small>No recent recordings</small></li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


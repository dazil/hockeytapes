@extends('layouts.app')

@section('title', 'Recordings - HockeyTapes')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="alert alert-warning alert-dismissible fade show">
        <h5><i class="bi bi-exclamation-triangle"></i> Import Warnings</h5>
        <ul class="mb-0">
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-camera-video"></i> Recordings</h1>
                <p class="text-muted">Manage your game recordings</p>
            </div>
            <div>
                <a href="{{ route('recordings.import') }}" class="btn btn-primary">
                    <i class="bi bi-upload"></i> Import Recordings
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($matchedCount) }}</h3>
                <small class="text-muted">Matched</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($unmatchedCount) }}</h3>
                <small class="text-muted">Unmatched</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($matchedCount + $unmatchedCount) }}</h3>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('recordings.index') }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search filename or teams...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="status">
                                <option value="">All Recordings</option>
                                <option value="matched" {{ request('status') == 'matched' ? 'selected' : '' }}>Matched</option>
                                <option value="unmatched" {{ request('status') == 'unmatched' ? 'selected' : '' }}>Unmatched</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('recordings.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle"></i> Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Filename</th>
                        <th>Parsed Date</th>
                        <th>Teams</th>
                        <th>Match</th>
                        <th>Confidence</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recordings as $recording)
                        <tr>
                            <td>
                                <strong>{{ $recording->filename }}</strong>
                                <br><small class="text-muted">{{ $recording->file_path }}</small>
                            </td>
                            <td>
                                @if($recording->parsed_date)
                                    {{ \Carbon\Carbon::parse($recording->parsed_date)->format('M d, Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($recording->parsed_away_team || $recording->parsed_home_team)
                                    @if($recording->parsed_away_team)
                                        <span class="badge bg-secondary">{{ $recording->parsed_away_team }}</span>
                                    @endif
                                    @if($recording->parsed_home_team)
                                        <i class="bi bi-arrow-right mx-1"></i>
                                        <span class="badge bg-secondary">{{ $recording->parsed_home_team }}</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($recording->nhlGame)
                                    <a href="{{ route('games.show', $recording->nhlGame->id) }}">
                                        {{ $recording->nhlGame->away_team }} @ {{ $recording->nhlGame->home_team }}
                                        <br><small>{{ $recording->nhlGame->date->format('M d, Y') }}</small>
                                    </a>
                                @else
                                    <span class="text-muted">Not matched</span>
                                @endif
                            </td>
                            <td>
                                @if($recording->match_confidence)
                                    <span class="badge bg-{{ $recording->match_confidence >= 80 ? 'success' : ($recording->match_confidence >= 50 ? 'warning' : 'danger') }}">
                                        {{ $recording->match_confidence }}%
                                    </span>
                                    <br><small class="text-muted">{{ $recording->match_method }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('recordings.show', $recording->id) }}" class="btn btn-outline-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($recording->nhl_game_id)
                                        <a href="{{ $recording->vlc_link }}" class="btn btn-outline-success" title="Open in VLC">
                                            <i class="bi bi-play-circle"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox"></i> No recordings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $recordings->links() }}
        </div>
    </div>
</div>
@endsection


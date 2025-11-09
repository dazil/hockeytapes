@extends('layouts.app')

@section('title', 'Recording Details - HockeyTapes')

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

<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('recordings.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Recordings
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-file-earmark-play"></i> Recording Details</h4>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Filename:</dt>
                    <dd class="col-sm-8"><code>{{ $recording->filename }}</code></dd>

                    <dt class="col-sm-4">File Path:</dt>
                    <dd class="col-sm-8"><code>{{ $recording->file_path }}</code></dd>

                    <dt class="col-sm-4">Parsed Date:</dt>
                    <dd class="col-sm-8">
                        @if($recording->parsed_date)
                            {{ \Carbon\Carbon::parse($recording->parsed_date)->format('F d, Y') }}
                        @else
                            <span class="text-muted">Not detected</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Parsed Teams:</dt>
                    <dd class="col-sm-8">
                        @if($recording->parsed_away_team || $recording->parsed_home_team)
                            @if($recording->parsed_away_team)
                                <span class="badge bg-secondary">{{ $recording->parsed_away_team }}</span>
                            @endif
                            @if($recording->parsed_home_team)
                                <i class="bi bi-arrow-right mx-1"></i>
                                <span class="badge bg-secondary">{{ $recording->parsed_home_team }}</span>
                            @endif
                        @else
                            <span class="text-muted">Not detected</span>
                        @endif
                    </dd>

                    @if($recording->match_confidence)
                    <dt class="col-sm-4">Match Confidence:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $recording->match_confidence >= 80 ? 'success' : ($recording->match_confidence >= 50 ? 'warning' : 'danger') }}">
                            {{ $recording->match_confidence }}%
                        </span>
                        <small class="text-muted ms-2">({{ $recording->match_method }})</small>
                    </dd>
                    @endif
                </dl>

                @if($recording->nhl_game_id)
                    <a href="{{ $recording->vlc_link }}" class="btn btn-success">
                        <i class="bi bi-play-circle"></i> Open in VLC
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        @if($recording->nhl_game_id)
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Matched Game</h5>
                    <form method="POST" action="{{ route('recordings.unmatch', $recording->id) }}" class="d-inline">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this match?')">
                            <i class="bi bi-x-circle"></i> Unmatch
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <h5>
                        <a href="{{ route('games.show', $recording->nhlGame->id) }}">
                            {{ $recording->nhlGame->away_team }} @ {{ $recording->nhlGame->home_team }}
                        </a>
                    </h5>
                    <p class="mb-2">
                        <strong>Date:</strong> {{ $recording->nhlGame->date->format('F d, Y') }}<br>
                        <strong>Score:</strong> {{ $recording->nhlGame->away_goals }} - {{ $recording->nhlGame->home_goals }}<br>
                        <strong>Type:</strong> <span class="badge bg-{{ $recording->nhlGame->type == 'Playoff' ? 'danger' : 'primary' }}">{{ $recording->nhlGame->type }}</span>
                    </p>
                    <a href="{{ route('games.show', $recording->nhlGame->id) }}" class="btn btn-sm btn-outline-primary">
                        View Game Details <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-search"></i> Manual Match</h5>
                </div>
                <div class="card-body">
                    @if(count($potentialMatches) > 0)
                        <p class="text-muted">Select a game to match this recording:</p>
                        <form method="POST" action="{{ route('recordings.match', $recording->id) }}">
                            @csrf
                            @method('POST')
                            <div class="mb-3">
                                <select name="game_id" class="form-select" required>
                                    <option value="">Select a game...</option>
                                    @foreach($potentialMatches as $game)
                                        <option value="{{ $game['id'] }}">
                                            {{ $game['away_team'] }} @ {{ $game['home_team'] }} - {{ \Carbon\Carbon::parse($game['date'])->format('M d, Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-link-45deg"></i> Match Recording
                            </button>
                        </form>
                    @else
                        <p class="text-muted">No potential matches found. You can search for games manually.</p>
                        <a href="{{ route('games.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i> Search Games
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection


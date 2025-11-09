@extends('layouts.app')

@section('title', 'Game Details - HockeyTapes')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('games.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Games
            </a>
            <a href="{{ route('games.edit', $game->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Edit Game
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <a href="{{ route('games.index', ['type' => $game->type]) }}" class="badge bg-{{ $game->type == 'Playoff' ? 'danger' : 'primary' }} text-decoration-none">
                        {{ $game->type }}
                    </a>
                    <a href="{{ route('games.index', ['date_from' => $game->date->format('Y-m-d'), 'date_to' => $game->date->format('Y-m-d')]) }}" class="text-decoration-none text-dark">
                        {{ $game->date->format('F d, Y') }}
                    </a>
                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 text-center">
                        <h4>
                            <a href="{{ route('games.index', ['teams' => [$game->away_team]]) }}" class="text-decoration-none">
                                {{ $game->away_team }}
                            </a>
                        </h4>
                        <h2 class="display-4">{{ $game->away_goals }}</h2>
                    </div>
                    <div class="col-md-6 text-center">
                        <h4>
                            <a href="{{ route('games.index', ['teams' => [$game->home_team]]) }}" class="text-decoration-none">
                                {{ $game->home_team }}
                            </a>
                        </h4>
                        <h2 class="display-4">{{ $game->home_goals }}</h2>
                    </div>
                </div>

                <hr>

                <dl class="row">
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('games.index', ['date_from' => $game->date->format('Y-m-d'), 'date_to' => $game->date->format('Y-m-d')]) }}" class="text-decoration-none">
                            {{ $game->date->format('l, F d, Y') }}
                        </a>
                    </dd>

                    @if($game->time)
                    <dt class="col-sm-4">Time:</dt>
                    <dd class="col-sm-8">{{ $game->time }}</dd>
                    @endif

                    <dt class="col-sm-4">Result:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $game->result == 'Full Time' ? 'success' : 'warning' }}">
                            {{ $game->result }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Season:</dt>
                    <dd class="col-sm-8">
                        @if($game->season)
                            <a href="{{ route('games.index', ['season' => $game->season]) }}" class="text-decoration-none">
                                {{ $game->season }}
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </dd>

                    @if($game->attendance)
                    <dt class="col-sm-4">Attendance:</dt>
                    <dd class="col-sm-8">{{ number_format($game->attendance) }}</dd>
                    @endif

                    @if($game->length)
                    <dt class="col-sm-4">Length:</dt>
                    <dd class="col-sm-8">{{ $game->length }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-camera-video"></i> Recordings</h5>
            </div>
            <div class="card-body">
                @if($recordings->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($recordings as $recording)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $recording->filename }}</strong>
                                        @if($recording->match_confidence)
                                            <br><small class="text-muted">Confidence: {{ $recording->match_confidence }}%</small>
                                        @endif
                                    </div>
                                    <a href="{{ $recording->vlc_link }}" class="btn btn-sm btn-primary" title="Open in VLC">
                                        <i class="bi bi-play-circle"></i>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No recordings matched to this game.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    /* Clickable filter links styling */
    a.text-decoration-none:hover {
        text-decoration: underline !important;
    }
    a.badge:hover {
        opacity: 0.85;
        transform: scale(1.05);
        transition: all 0.2s;
    }
    h4 a:hover {
        opacity: 0.8;
        transition: opacity 0.2s;
    }
</style>
@endsection


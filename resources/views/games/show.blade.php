@extends('layouts.app')

@section('title', 'Game Details - HockeyTapes')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('games.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Games
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <span class="badge bg-{{ $game->type == 'Playoff' ? 'danger' : 'primary' }}">{{ $game->type }}</span>
                    {{ $game->date->format('F d, Y') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 text-center">
                        <h4>{{ $game->away_team }}</h4>
                        <h2 class="display-4">{{ $game->away_goals }}</h2>
                    </div>
                    <div class="col-md-6 text-center">
                        <h4>{{ $game->home_team }}</h4>
                        <h2 class="display-4">{{ $game->home_goals }}</h2>
                    </div>
                </div>

                <hr>

                <dl class="row">
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">{{ $game->date->format('l, F d, Y') }}</dd>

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
                    <dd class="col-sm-8">{{ $game->season }}</dd>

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


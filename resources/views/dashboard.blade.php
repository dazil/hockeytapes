@extends('layouts.app')

@section('title', 'Dashboard - HockeyTapes')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
        <p class="text-muted">Overview of your NHL game library</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="display-4 mb-2">{{ number_format($totalGames) }}</h2>
                <p class="text-muted mb-0">Total Games</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="display-4 mb-2">{{ number_format($totalRecordings) }}</h2>
                <p class="text-muted mb-0">Total Recordings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <h2 class="display-4 mb-2">{{ number_format($matchedRecordings) }}</h2>
                <p class="mb-0">Matched</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-warning text-white">
            <div class="card-body">
                <h2 class="display-4 mb-2">{{ number_format($unmatchedRecordings) }}</h2>
                <p class="mb-0">Unmatched</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Games by Season</h5>
            </div>
            <div class="card-body">
                @if($gamesBySeason->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Season</th>
                                    <th>Games</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gamesBySeason as $season)
                                    @php
                                        $percentage = ($season->count / $totalGames) * 100;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $season->season }}</strong></td>
                                        <td>{{ number_format($season->count) }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%">
                                                    {{ number_format($percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No season data available.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Games by Type</h5>
            </div>
            <div class="card-body">
                @if($gamesByType->count() > 0)
                    <div class="row">
                        @foreach($gamesByType as $type)
                            @php
                                $percentage = ($type->count / $totalGames) * 100;
                            @endphp
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span><strong>{{ $type->type }}</strong></span>
                                    <span>{{ number_format($type->count) }} ({{ number_format($percentage, 1) }}%)</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-{{ $type->type == 'Playoff' ? 'danger' : 'primary' }}" 
                                         role="progressbar" 
                                         style="width: {{ $percentage }}%">
                                        {{ number_format($percentage, 1) }}%
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No type data available.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if($recordingsByTeam->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Recordings by Team (Top 10)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Recordings</th>
                                <th>Bar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recordingsByTeam as $team)
                                @php
                                    $maxCount = $recordingsByTeam->max('count');
                                    $percentage = ($team->count / $maxCount) * 100;
                                @endphp
                                <tr>
                                    <td><strong>{{ $team->team }}</strong></td>
                                    <td>{{ number_format($team->count) }}</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-info" 
                                                 role="progressbar" 
                                                 style="width: {{ $percentage }}%">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <h5>Quick Actions</h5>
                <div class="btn-group mt-3">
                    <a href="{{ route('games.index') }}" class="btn btn-primary">
                        <i class="bi bi-calendar-event"></i> Browse Games
                    </a>
                    <a href="{{ route('recordings.index') }}" class="btn btn-success">
                        <i class="bi bi-camera-video"></i> Manage Recordings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


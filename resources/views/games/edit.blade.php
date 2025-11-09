@extends('layouts.app')

@section('title', 'Edit Game - HockeyTapes')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('games.show', $game->id) }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Game
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Game Details
                </h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Please fix the following errors:</h5>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('games.update', $game->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                   id="date" name="date" value="{{ old('date', $game->date->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="time" class="form-label">Time</label>
                            <input type="time" class="form-control @error('time') is-invalid @enderror" 
                                   id="time" name="time" 
                                   value="{{ old('time', $game->time ? (is_string($game->time) ? substr($game->time, 0, 5) : $game->time->format('H:i')) : '') }}">
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="away_team" class="form-label">Away Team <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('away_team') is-invalid @enderror" 
                                   id="away_team" name="away_team" 
                                   list="teams-list" 
                                   value="{{ old('away_team', $game->away_team) }}" required>
                            <datalist id="teams-list">
                                @foreach($teams as $team)
                                    <option value="{{ $team }}">
                                @endforeach
                            </datalist>
                            @error('away_team')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="away_goals" class="form-label">Away Goals <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('away_goals') is-invalid @enderror" 
                                   id="away_goals" name="away_goals" 
                                   value="{{ old('away_goals', $game->away_goals) }}" 
                                   min="0" required>
                            @error('away_goals')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="home_team" class="form-label">Home Team <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('home_team') is-invalid @enderror" 
                                   id="home_team" name="home_team" 
                                   list="teams-list" 
                                   value="{{ old('home_team', $game->home_team) }}" required>
                            @error('home_team')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="home_goals" class="form-label">Home Goals <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('home_goals') is-invalid @enderror" 
                                   id="home_goals" name="home_goals" 
                                   value="{{ old('home_goals', $game->home_goals) }}" 
                                   min="0" required>
                            @error('home_goals')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="type" class="form-label">Game Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="Regular Season" {{ old('type', $game->type) == 'Regular Season' ? 'selected' : '' }}>
                                    Regular Season
                                </option>
                                <option value="Playoff" {{ old('type', $game->type) == 'Playoff' ? 'selected' : '' }}>
                                    Playoff
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="result" class="form-label">Result <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('result') is-invalid @enderror" 
                                   id="result" name="result" 
                                   value="{{ old('result', $game->result) }}" 
                                   placeholder="e.g., Full Time, Overtime, Shootout" required>
                            @error('result')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="season" class="form-label">Season</label>
                            <input type="text" class="form-control @error('season') is-invalid @enderror" 
                                   id="season" name="season" 
                                   value="{{ old('season', $game->season) }}" 
                                   placeholder="e.g., 2023-24">
                            @error('season')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="attendance" class="form-label">Attendance</label>
                            <input type="number" class="form-control @error('attendance') is-invalid @enderror" 
                                   id="attendance" name="attendance" 
                                   value="{{ old('attendance', $game->attendance) }}" 
                                   min="0">
                            @error('attendance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="length" class="form-label">Length (minutes)</label>
                            <input type="number" class="form-control @error('length') is-invalid @enderror" 
                                   id="length" name="length" 
                                   value="{{ old('length', $game->length) }}" 
                                   min="0">
                            @error('length')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('games.show', $game->id) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


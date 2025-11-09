@extends('layouts.app')

@section('title', 'Preview Import - HockeyTapes')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('recordings.import') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Upload
        </a>
        <h1><i class="bi bi-eye"></i> Preview Import</h1>
        <p class="text-muted">Review and adjust matches before importing {{ $totalRows }} recording(s)</p>
    </div>
</div>

@if(count($errors) > 0)
    <div class="alert alert-warning">
        <h5><i class="bi bi-exclamation-triangle"></i> Warnings</h5>
        <ul class="mb-0">
            @foreach($errors as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('recordings.import.process') }}" id="importForm">
    @csrf
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">Import Actions</h5>
                            <small class="text-muted">Select all rows to import, or skip individual rows</small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                                <i class="bi bi-check-square"></i> Select All
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                                <i class="bi bi-square"></i> Deselect All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($previewData as $index => $data)
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input row-checkbox" type="checkbox" 
                                   name="skip_rows[]" value="{{ $index }}" 
                                   id="skip_{{ $index }}" 
                                   onchange="updateRowVisibility({{ $index }})">
                            <label class="form-check-label" for="skip_{{ $index }}">
                                <strong>Row {{ $index + 1 }}</strong> <small class="text-muted">(check to skip)</small>
                            </label>
                        </div>
                        <div>
                            @if($data['match'])
                                <span class="badge bg-{{ $data['match']['confidence'] >= 80 ? 'success' : ($data['match']['confidence'] >= 50 ? 'warning' : 'danger') }}">
                                    Auto-matched ({{ $data['match']['confidence'] }}% - {{ $data['match']['method'] }})
                                </span>
                            @else
                                <span class="badge bg-secondary">No auto-match</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body" id="row_content_{{ $index }}">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="bi bi-file-earmark-play"></i> Recording Info</h6>
                                <dl class="row mb-0">
                                    <dt class="col-sm-4">Filename:</dt>
                                    <dd class="col-sm-8"><code>{{ $data['filename'] }}</code></dd>
                                    
                                    <dt class="col-sm-4">Path:</dt>
                                    <dd class="col-sm-8"><code class="small">{{ $data['file_path'] }}</code></dd>
                                    
                                    <dt class="col-sm-4">Parsed Date:</dt>
                                    <dd class="col-sm-8">
                                        @if($data['parsed_date'])
                                            {{ \Carbon\Carbon::parse($data['parsed_date'])->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">Not detected</span>
                                        @endif
                                    </dd>
                                    
                                    <dt class="col-sm-4">Parsed Teams:</dt>
                                    <dd class="col-sm-8">
                                        @if($data['parsed_away_team'] || $data['parsed_home_team'])
                                            @if($data['parsed_away_team'])
                                                <span class="badge bg-secondary">{{ $data['parsed_away_team'] }}</span>
                                            @endif
                                            @if($data['parsed_home_team'])
                                                <i class="bi bi-arrow-right mx-1"></i>
                                                <span class="badge bg-secondary">{{ $data['parsed_home_team'] }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Not detected</span>
                                        @endif
                                    </dd>
                                </dl>
                            </div>
                            
                            <div class="col-md-6">
                                <h6><i class="bi bi-link-45deg"></i> Match to Game</h6>
                                
                                @if($data['game'])
                                    <div class="alert alert-{{ $data['match']['confidence'] >= 80 ? 'success' : ($data['match']['confidence'] >= 50 ? 'warning' : 'info') }} mb-3">
                                        <strong>Auto-matched:</strong><br>
                                        {{ $data['game']['away_team'] }} @ {{ $data['game']['home_team'] }}<br>
                                        <small>{{ \Carbon\Carbon::parse($data['game']['date'])->format('M d, Y') }}</small>
                                    </div>
                                @endif
                                
                                <div class="mb-3">
                                    <label for="match_{{ $index }}" class="form-label">
                                        @if($data['game'])
                                            Override Match:
                                        @else
                                            Select Game:
                                        @endif
                                    </label>
                                    <select class="form-select" name="matches[{{ $index }}]" id="match_{{ $index }}">
                                        <option value="">@if($data['game']) Keep auto-match @else No match @endif</option>
                                        @foreach($data['potential_matches'] as $game)
                                            <option value="{{ $game['id'] }}" 
                                                    @if($data['game'] && $data['game']['id'] == $game['id']) selected @endif>
                                                {{ $game['away_team'] }} @ {{ $game['home_team'] }} - {{ \Carbon\Carbon::parse($game['date'])->format('M d, Y') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if(count($data['potential_matches']) == 0)
                                        <small class="text-muted">No potential matches found. You can search for games manually after import.</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Ready to import?</strong>
                            <p class="mb-0 text-muted">Review your selections above. Rows with checked boxes will be skipped.</p>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Import Recordings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function selectAll() {
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.checked = false; // Uncheck = include in import
            updateRowVisibility(checkbox.value);
        });
    }

    function deselectAll() {
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.checked = true; // Check = skip
            updateRowVisibility(checkbox.value);
        });
    }
    
    // Initialize all rows as skipped by default
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            updateRowVisibility(checkbox.value);
        });
    });

    function updateRowVisibility(index) {
        const checkbox = document.getElementById('skip_' + index);
        const rowContent = document.getElementById('row_content_' + index);
        const card = rowContent.closest('.card');
        
        if (checkbox.checked) {
            card.style.opacity = '0.5';
            card.querySelectorAll('input, select').forEach(el => {
                el.disabled = true;
            });
        } else {
            card.style.opacity = '1';
            card.querySelectorAll('input, select').forEach(el => {
                el.disabled = false;
            });
        }
    }


    // Prevent form submission if all rows are skipped
    document.getElementById('importForm').addEventListener('submit', function(e) {
        const checkedBoxes = document.querySelectorAll('.row-checkbox:checked').length;
        const totalRows = document.querySelectorAll('.row-checkbox').length;
        
        if (checkedBoxes === totalRows) {
            e.preventDefault();
            alert('Please select at least one row to import, or go back to cancel.');
            return false;
        }
    });
</script>
@endsection


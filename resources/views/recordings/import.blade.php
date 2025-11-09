@extends('layouts.app')

@section('title', 'Import Recordings - HockeyTapes')

@section('content')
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
        <h1><i class="bi bi-upload"></i> Import Recordings</h1>
        <p class="text-muted">Upload a CSV file to import recordings and match them to NHL games</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-spreadsheet"></i> Upload CSV File</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('recordings.import.preview') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">CSV File</label>
                        <input type="file" class="form-control @error('csv_file') is-invalid @enderror" 
                               id="csv_file" name="csv_file" accept=".csv,.txt" required>
                        <div class="form-text">
                            Maximum file size: 10MB. File must be CSV format with at least 2 columns: filename, path
                        </div>
                        @error('csv_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Preview Import
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> CSV Format</h5>
            </div>
            <div class="card-body">
                <p>The CSV file should have the following format:</p>
                <pre class="bg-light p-3 rounded"><code>filename,path
2024-01-15_Toronto_Maple_Leafs_vs_Boston_Bruins.mp4,2024/2024-01-15_TOR_BOS.mp4
2024-02-20_MTL_vs_NYR.mkv,2024/2024-02-20_MTL_NYR.mkv</code></pre>
                
                <div class="alert alert-info mt-3">
                    <strong><i class="bi bi-info-circle"></i> Important:</strong> The CSV should contain <strong>relative paths only</strong> (no drive letters, no prefix). 
                    The system will automatically prepend the configured path prefix when displaying/using paths.
                </div>
                
                <h6 class="mt-3">Column Requirements:</h6>
                <ul class="small">
                    <li><strong>filename</strong>: The filename (will be parsed for date and teams)</li>
                    <li><strong>path</strong>: Relative file path (e.g., <code>2024/game1.mp4</code> or <code>recordings/game1.mp4</code>)</li>
                </ul>

                <h6 class="mt-3">Supported Date Formats:</h6>
                <ul class="small">
                    <li>YYYY-MM-DD (e.g., 2024-01-15)</li>
                    <li>MM-DD-YYYY (e.g., 01-15-2024)</li>
                    <li>YYYYMMDD (e.g., 20240115)</li>
                    <li>M/D/YYYY (e.g., 1/15/2024)</li>
                </ul>

                <h6 class="mt-3">Team Detection:</h6>
                <p class="small mb-0">The system will automatically detect team names from filenames, including common abbreviations (TOR, BOS, MTL, etc.)</p>

                <div class="mt-3">
                    <a href="{{ asset('sample_recordings.csv') }}" class="btn btn-sm btn-outline-primary" download>
                        <i class="bi bi-download"></i> Download Sample CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


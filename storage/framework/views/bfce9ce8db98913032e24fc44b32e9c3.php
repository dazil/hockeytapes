<?php $__env->startSection('title', 'Import Recordings - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-12">
        <a href="<?php echo e(route('recordings.index')); ?>" class="btn btn-secondary mb-3">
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
                <form method="POST" action="<?php echo e(route('recordings.import.preview')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">CSV File</label>
                        <input type="file" class="form-control <?php $__errorArgs = ['csv_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="csv_file" name="csv_file" accept=".csv,.txt" required>
                        <div class="form-text">
                            Maximum file size: 10MB. File must be CSV format with at least 2 columns: filename, path
                        </div>
                        <?php $__errorArgs = ['csv_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
2024-01-15_Toronto_Maple_Leafs_vs_Boston_Bruins.mp4,/media/recordings/game1.mp4
2024-02-20_MTL_vs_NYR.mkv,/media/recordings/game2.mkv</code></pre>
                
                <h6 class="mt-3">Column Requirements:</h6>
                <ul class="small">
                    <li><strong>filename</strong>: The filename (will be parsed for date and teams)</li>
                    <li><strong>path</strong>: Full file path to the recording</li>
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
                    <a href="<?php echo e(asset('sample_recordings.csv')); ?>" class="btn btn-sm btn-outline-primary" download>
                        <i class="bi bi-download"></i> Download Sample CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/recordings/import.blade.php ENDPATH**/ ?>
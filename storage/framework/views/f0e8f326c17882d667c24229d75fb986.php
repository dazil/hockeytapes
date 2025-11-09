<?php $__env->startSection('title', 'Settings - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <h1><i class="bi bi-gear"></i> Settings</h1>
        <p class="text-muted">Manage application settings and administration</p>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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
                                <p class="text-muted mb-0 fs-4"><?php echo e(number_format($totalGames)); ?></p>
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
                                <p class="text-muted mb-0 fs-4"><?php echo e(number_format($totalRecordings)); ?></p>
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
                                <p class="text-muted mb-0 fs-4"><?php echo e(number_format($matchedRecordings)); ?></p>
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
                                <p class="text-muted mb-0 fs-4"><?php echo e(number_format($unmatchedRecordings)); ?></p>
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
                <?php if(count($dbSize) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th class="text-end">Size (MB)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $dbSize; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($table->Table); ?></td>
                                        <td class="text-end"><?php echo e($table->{'Size (MB)'}); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Database size information unavailable</p>
                <?php endif; ?>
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
                <form method="POST" action="<?php echo e(route('settings.update-recording-path-prefix')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="recording_path_prefix" class="form-label">Recording Path Prefix</label>
                        <input type="text" 
                               class="form-control <?php $__errorArgs = ['recording_path_prefix'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="recording_path_prefix" 
                               name="recording_path_prefix" 
                               value="<?php echo e(old('recording_path_prefix', $recordingPathPrefix)); ?>"
                               placeholder="e.g., C:\Recordings\ or /media/recordings/">
                        <div class="form-text">
                            <strong>Purpose:</strong> This prefix will be stripped from paths when storing recordings, and prepended when displaying them.<br>
                            <strong>Examples:</strong><br>
                            • Windows: <code>C:\Recordings\</code> or <code>D:\Hockey\</code><br>
                            • Linux/Mac: <code>/media/recordings/</code> or <code>/Users/username/Videos/</code><br>
                            <strong>Note:</strong> Paths are stored without this prefix and without drive letters for cross-platform compatibility.
                        </div>
                        <?php $__errorArgs = ['recording_path_prefix'];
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
                    <form method="POST" action="<?php echo e(route('settings.clear-cache')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-trash"></i> Clear Cache
                        </button>
                    </form>
                    <form method="POST" action="<?php echo e(route('settings.optimize-database')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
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
                            <?php $__empty_1 = true; $__currentLoopData = $recentGames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li class="mb-2">
                                    <small>
                                        <a href="<?php echo e(route('games.show', $game->id)); ?>">
                                            <?php echo e($game->away_team); ?> @ <?php echo e($game->home_team); ?>

                                        </a>
                                        <span class="text-muted">- <?php echo e($game->date->format('M d, Y')); ?></span>
                                    </small>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <li class="text-muted"><small>No recent games</small></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Recent Recordings</h6>
                        <ul class="list-unstyled">
                            <?php $__empty_1 = true; $__currentLoopData = $recentRecordings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recording): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li class="mb-2">
                                    <small>
                                        <a href="<?php echo e(route('recordings.show', $recording->id)); ?>">
                                            <?php echo e($recording->filename); ?>

                                        </a>
                                        <span class="text-muted">- <?php echo e($recording->created_at->format('M d, Y')); ?></span>
                                    </small>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <li class="text-muted"><small>No recent recordings</small></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/settings/index.blade.php ENDPATH**/ ?>
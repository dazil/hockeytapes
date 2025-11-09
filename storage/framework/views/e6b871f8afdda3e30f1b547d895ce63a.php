<?php $__env->startSection('title', 'Recordings - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('import_errors') && count(session('import_errors')) > 0): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <h5><i class="bi bi-exclamation-triangle"></i> Import Warnings</h5>
        <ul class="mb-0">
            <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-camera-video"></i> Recordings</h1>
                <p class="text-muted">Manage your game recordings</p>
            </div>
            <div>
                <a href="<?php echo e(route('recordings.import')); ?>" class="btn btn-primary">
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
                <h3 class="mb-0"><?php echo e(number_format($matchedCount)); ?></h3>
                <small class="text-muted">Matched</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0"><?php echo e(number_format($unmatchedCount)); ?></h3>
                <small class="text-muted">Unmatched</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0"><?php echo e(number_format($matchedCount + $unmatchedCount)); ?></h3>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('recordings.index')); ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search filename or teams...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="status">
                                <option value="">All Recordings</option>
                                <option value="matched" <?php echo e(request('status') == 'matched' ? 'selected' : ''); ?>>Matched</option>
                                <option value="unmatched" <?php echo e(request('status') == 'unmatched' ? 'selected' : ''); ?>>Unmatched</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('recordings.index')); ?>" class="btn btn-secondary w-100"><i class="bi bi-x-circle"></i> Clear</a>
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
                    <?php $__empty_1 = true; $__currentLoopData = $recordings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recording): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <strong><?php echo e($recording->filename); ?></strong>
                                <br><small class="text-muted"><?php echo e($recording->file_path); ?></small>
                            </td>
                            <td>
                                <?php if($recording->parsed_date): ?>
                                    <?php echo e(\Carbon\Carbon::parse($recording->parsed_date)->format('M d, Y')); ?>

                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($recording->parsed_away_team || $recording->parsed_home_team): ?>
                                    <?php if($recording->parsed_away_team): ?>
                                        <span class="badge bg-secondary"><?php echo e($recording->parsed_away_team); ?></span>
                                    <?php endif; ?>
                                    <?php if($recording->parsed_home_team): ?>
                                        <i class="bi bi-arrow-right mx-1"></i>
                                        <span class="badge bg-secondary"><?php echo e($recording->parsed_home_team); ?></span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($recording->nhlGame): ?>
                                    <a href="<?php echo e(route('games.show', $recording->nhlGame->id)); ?>">
                                        <?php echo e($recording->nhlGame->away_team); ?> @ <?php echo e($recording->nhlGame->home_team); ?>

                                        <br><small><?php echo e($recording->nhlGame->date->format('M d, Y')); ?></small>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Not matched</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($recording->match_confidence): ?>
                                    <span class="badge bg-<?php echo e($recording->match_confidence >= 80 ? 'success' : ($recording->match_confidence >= 50 ? 'warning' : 'danger')); ?>">
                                        <?php echo e($recording->match_confidence); ?>%
                                    </span>
                                    <br><small class="text-muted"><?php echo e($recording->match_method); ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo e(route('recordings.show', $recording->id)); ?>" class="btn btn-outline-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if($recording->nhl_game_id): ?>
                                        <a href="<?php echo e($recording->vlc_link); ?>" class="btn btn-outline-success" title="Open in VLC">
                                            <i class="bi bi-play-circle"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox"></i> No recordings found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($recordings->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/recordings/index.blade.php ENDPATH**/ ?>
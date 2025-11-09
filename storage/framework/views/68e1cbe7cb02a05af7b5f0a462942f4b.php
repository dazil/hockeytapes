<?php $__env->startSection('title', 'Dashboard - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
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
                <h2 class="display-4 mb-2"><?php echo e(number_format($totalGames)); ?></h2>
                <p class="text-muted mb-0">Total Games</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="display-4 mb-2"><?php echo e(number_format($totalRecordings)); ?></h2>
                <p class="text-muted mb-0">Total Recordings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <h2 class="display-4 mb-2"><?php echo e(number_format($matchedRecordings)); ?></h2>
                <p class="mb-0">Matched</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-warning text-white">
            <div class="card-body">
                <h2 class="display-4 mb-2"><?php echo e(number_format($unmatchedRecordings)); ?></h2>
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
                <?php if($gamesBySeason->count() > 0): ?>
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
                                <?php $__currentLoopData = $gamesBySeason; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $season): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $percentage = ($season->count / $totalGames) * 100;
                                    ?>
                                    <tr>
                                        <td><strong><?php echo e($season->season); ?></strong></td>
                                        <td><?php echo e(number_format($season->count)); ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" style="width: <?php echo e($percentage); ?>%">
                                                    <?php echo e(number_format($percentage, 1)); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No season data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Games by Type</h5>
            </div>
            <div class="card-body">
                <?php if($gamesByType->count() > 0): ?>
                    <div class="row">
                        <?php $__currentLoopData = $gamesByType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $percentage = ($type->count / $totalGames) * 100;
                            ?>
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span><strong><?php echo e($type->type); ?></strong></span>
                                    <span><?php echo e(number_format($type->count)); ?> (<?php echo e(number_format($percentage, 1)); ?>%)</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-<?php echo e($type->type == 'Playoff' ? 'danger' : 'primary'); ?>" 
                                         role="progressbar" 
                                         style="width: <?php echo e($percentage); ?>%">
                                        <?php echo e(number_format($percentage, 1)); ?>%
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No type data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if($recordingsByTeam->count() > 0): ?>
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
                            <?php $__currentLoopData = $recordingsByTeam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $maxCount = $recordingsByTeam->max('count');
                                    $percentage = ($team->count / $maxCount) * 100;
                                ?>
                                <tr>
                                    <td><strong><?php echo e($team->team); ?></strong></td>
                                    <td><?php echo e(number_format($team->count)); ?></td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-info" 
                                                 role="progressbar" 
                                                 style="width: <?php echo e($percentage); ?>%">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <h5>Quick Actions</h5>
                <div class="btn-group mt-3">
                    <a href="<?php echo e(route('games.index')); ?>" class="btn btn-primary">
                        <i class="bi bi-calendar-event"></i> Browse Games
                    </a>
                    <a href="<?php echo e(route('recordings.index')); ?>" class="btn btn-success">
                        <i class="bi bi-camera-video"></i> Manage Recordings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard.blade.php ENDPATH**/ ?>
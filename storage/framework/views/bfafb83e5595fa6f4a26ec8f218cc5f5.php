<?php $__env->startSection('title', 'Game Details - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <a href="<?php echo e(route('games.index')); ?>" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Games
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <span class="badge bg-<?php echo e($game->type == 'Playoff' ? 'danger' : 'primary'); ?>"><?php echo e($game->type); ?></span>
                    <?php echo e($game->date->format('F d, Y')); ?>

                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 text-center">
                        <h4><?php echo e($game->away_team); ?></h4>
                        <h2 class="display-4"><?php echo e($game->away_goals); ?></h2>
                    </div>
                    <div class="col-md-6 text-center">
                        <h4><?php echo e($game->home_team); ?></h4>
                        <h2 class="display-4"><?php echo e($game->home_goals); ?></h2>
                    </div>
                </div>

                <hr>

                <dl class="row">
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8"><?php echo e($game->date->format('l, F d, Y')); ?></dd>

                    <?php if($game->time): ?>
                    <dt class="col-sm-4">Time:</dt>
                    <dd class="col-sm-8"><?php echo e($game->time); ?></dd>
                    <?php endif; ?>

                    <dt class="col-sm-4">Result:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?php echo e($game->result == 'Full Time' ? 'success' : 'warning'); ?>">
                            <?php echo e($game->result); ?>

                        </span>
                    </dd>

                    <dt class="col-sm-4">Season:</dt>
                    <dd class="col-sm-8"><?php echo e($game->season); ?></dd>

                    <?php if($game->attendance): ?>
                    <dt class="col-sm-4">Attendance:</dt>
                    <dd class="col-sm-8"><?php echo e(number_format($game->attendance)); ?></dd>
                    <?php endif; ?>

                    <?php if($game->length): ?>
                    <dt class="col-sm-4">Length:</dt>
                    <dd class="col-sm-8"><?php echo e($game->length); ?></dd>
                    <?php endif; ?>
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
                <?php if($recordings->count() > 0): ?>
                    <ul class="list-group list-group-flush">
                        <?php $__currentLoopData = $recordings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recording): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?php echo e($recording->filename); ?></strong>
                                        <?php if($recording->match_confidence): ?>
                                            <br><small class="text-muted">Confidence: <?php echo e($recording->match_confidence); ?>%</small>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?php echo e($recording->vlc_link); ?>" class="btn btn-sm btn-primary" title="Open in VLC">
                                        <i class="bi bi-play-circle"></i>
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">No recordings matched to this game.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/games/show.blade.php ENDPATH**/ ?>
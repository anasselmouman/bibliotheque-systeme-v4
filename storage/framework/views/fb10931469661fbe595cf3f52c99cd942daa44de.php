<?php $__env->startSection('title', 'Domaines'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/user/domaines.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="domaines-page">
    <div class="domaines-header">
        <h1 class="domaines-title">Domaines</h1>
        <p class="domaines-description">Sélectionnez un domaine pour voir les livres disponibles</p>
    </div>

    <div class="domaines-grid">
        <?php $__currentLoopData = $domaines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domaine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('user.domaines.books', $domaine->id)); ?>" class="domaine-card">
                <div class="domaine-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h3 class="domaine-title"><?php echo e($domaine->domaine); ?></h3>
                <p class="domaine-count">
                    <i class="bi bi-book"></i>
                    <?php echo e($domaine->documents()->count()); ?> livres
                </p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/users/selectDm.blade.php ENDPATH**/ ?>
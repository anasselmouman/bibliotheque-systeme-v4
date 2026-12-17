<?php $__env->startSection('title', 'Select Domain'); ?>

<?php $__env->startSection('styles'); ?>
<link href="<?php echo e(asset('css/admin/documents-select.css')); ?>" rel="stylesheet">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="select-header">
    <h1>Choisissez un domaine pour ajouter un document</h1>
</div>

<div class="domaines-grid">
    <?php $__currentLoopData = $domaines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domaine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('documents.create', $domaine->id)); ?>" class="domaine-card">
            <div class="domaine-icon">
                <i class="bi bi-folder"></i>
            </div>
            <div class="domaine-content">
                <h3 class="domaine-title"><?php echo e($domaine->domaine); ?></h3>
                <p class="domaine-description">Ajouter un nouveau document dans ce domaine</p>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<a href="<?php echo e(route('documents.index')); ?>" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    Retour
</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/documents/select.blade.php ENDPATH**/ ?>
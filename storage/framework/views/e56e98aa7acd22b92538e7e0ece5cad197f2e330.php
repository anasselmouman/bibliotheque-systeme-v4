<?php $__env->startSection('title', 'Select Domain'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .select-header {
        margin-bottom: 2rem;
    }

    .select-header h1 {
        font-size: 1.5rem;
        margin: 0;
        color: var(--text-color);
    }

    .domaines-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .domaine-card {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .domaine-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .domaine-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--primary-color);
        color: white;
        font-size: 1.5rem;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .domaine-content {
        flex: 1;
    }

    .domaine-title {
        font-size: 1rem;
        font-weight: 500;
        color: var(--text-color);
        margin: 0 0 0.25rem 0;
    }

    .domaine-description {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin: 0;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: var(--text-color);
        background: #f8f9fa;
        border: 1px solid var(--border-color);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .back-btn:hover {
        background: #f1f3f5;
        transform: translateY(-1px);
    }

    .back-btn i {
        font-size: 1rem;
    }
</style>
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

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/documents/select.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Documents'); ?>

<?php $__env->startSection('styles'); ?>
<link href="<?php echo e(asset('css/admin/documents-index.css')); ?>" rel="stylesheet">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <span class="message"><?php echo e(session('success')); ?></span>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span class="message"><?php echo e(session('error')); ?></span>
    </div>
<?php endif; ?>

<div class="domaines-container">
        <h2 class="mb-3">Domaines disponibles</h2>
        <div class="domaines-scroll">
            <?php $__currentLoopData = $domaines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domaine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('domaine.index', $domaine->id)); ?>" 
                   class="domaine-btn <?php echo e(request()->route('id') == $domaine->id ? 'active' : ''); ?>">
                    <?php echo e($domaine->domaine); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

<div class="page-header">
    <h1>Documents</h1>
    <a href="<?php echo e(route('documents.select')); ?>" class="action-btn action-btn-primary">
        <i class="bi bi-plus-circle"></i>
        Ajouter un document
    </a>
</div>

<div class="search-container">
    <form method="GET" action="<?php echo e(route('documents.index')); ?>" class="search-form">
        <input type="text" 
               name="search" 
               class="search-input" 
               placeholder="Rechercher par titre ou code"
               value="<?php echo e(request('search')); ?>">
        <button type="submit" class="search-btn">
            <i class="bi bi-search"></i>
            Rechercher
        </button>
    </form>
</div>

<div class="documents-table">
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Titre</th>
                <th>Domaine</th>
                <th>Auteur</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr onclick="window.location='/admin/documents/<?php echo e($Doc->codeDoc); ?>'">
                <td><?php echo e($Doc->codeDoc); ?></td>
                <td class="title-cell">
                    <?php
                        $imagePath = 'images/books/' . $Doc->codeDoc . '.jpg';
                        $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
                    ?>
                    <?php if($imageUrl): ?>
                        <img src="<?php echo e($imageUrl); ?>" alt="Couverture de <?php echo e($Doc->titre); ?>" class="book-thumbnail">
                    <?php endif; ?>
                    <span class="book-title"><?php echo e($Doc->titre); ?></span>
                </td>
                <td><?php echo e($Doc->domaine->domaine); ?></td>
                <td><?php echo e($Doc->auteur); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="pagination-container">
    <?php echo e($documents->appends(request()->except('page'))->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('hide');
                setTimeout(() => {
                    alert.remove();
                }, 4000);
            }, 4000);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/documents/index.blade.php ENDPATH**/ ?>
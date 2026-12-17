<?php $__env->startSection('title', 'Documents du domaine'); ?>

<?php $__env->startSection('styles'); ?>
<link href="<?php echo e(asset('css/admin/domain-documents.css')); ?>" rel="stylesheet">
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

<div class="domain-header">
    <h1 class="domain-title">Domaine : <?php echo e($domaine->domaine); ?></h1>
    <a href="<?php echo e(route('documents.create', $domaine->id)); ?>" class="add-doc-btn">
        <i class="bi bi-plus-circle"></i>
        Ajouter un document
    </a>
</div>

<div class="filters-container">
    <form method="GET" action="<?php echo e(route('domaine.index', $domaine->id)); ?>" class="search-form">
        <input type="text" 
               name="search" 
               class="search-input"
               placeholder="Rechercher par titre ou code"
               value="<?php echo e(request('search')); ?>">
        <button type="submit" class="search-button">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <form method="GET" action="<?php echo e(route('domaine.index', $domaine->id)); ?>">
        <?php if(request('search')): ?> <input type="hidden" name="search" value="<?php echo e(request('search')); ?>"> <?php endif; ?>
        <?php if(request('type')): ?> <input type="hidden" name="type" value="<?php echo e(request('type')); ?>"> <?php endif; ?>
        <select name="theme_id" 
                class="filter-select" 
                onchange="this.form.submit()">
            <option value="">Tous les thèmes</option>
            <?php $__currentLoopData = $domaine->themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($theme->id); ?>" <?php echo e(request('theme_id') == $theme->id ? 'selected' : ''); ?>>
                    <?php echo e($theme->theme); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>

    <form method="GET" action="<?php echo e(route('domaine.index', $domaine->id)); ?>">
        <?php if(request('search')): ?> <input type="hidden" name="search" value="<?php echo e(request('search')); ?>"> <?php endif; ?>
        <?php if(request('theme_id')): ?> <input type="hidden" name="theme_id" value="<?php echo e(request('theme_id')); ?>"> <?php endif; ?>
        <select name="type" 
                class="filter-select" 
                onchange="this.form.submit()">
            <option value="">Tous les types</option>
            <?php $types = ['livre', 'rapport', 'fascicule', 'autre']; ?>
            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type); ?>" <?php echo e(request('type') == $type ? 'selected' : ''); ?>>
                    <?php echo e(ucfirst($type)); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
</div>

<?php if($documents->isEmpty()): ?>
    <div class="empty-state">
        <i class="bi bi-search empty-state-icon"></i>
        <p class="empty-state-text">Aucun document trouvé pour ce domaine.</p>
    </div>
<?php else: ?>
    <div class="documents-table">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Titre</th>
                    <th>Thème</th>
                    <th>Auteur</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr onclick="window.location='/admin/documents/<?php echo e($doc->codeDoc); ?>'">
                        <td class="document-code"><?php echo e($doc->codeDoc); ?></td>
                        <td class="document-title">
                            <?php
                                $imagePath = 'images/books/' . $doc->codeDoc . '.jpg';
                                $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
                            ?>
                            <?php if($imageUrl): ?>
                                <img src="<?php echo e($imageUrl); ?>" alt="Couverture de <?php echo e($doc->titre); ?>" class="book-thumbnail">
                            <?php endif; ?>
                            <span class="book-title"><?php echo e($doc->titre); ?></span>
                        </td>
                        <td><?php echo e($doc->theme->theme ?? '-'); ?></td>
                        <td><?php echo e($doc->auteur); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="pagination-container">
    <?php echo e($documents->appends(request()->except('page'))->links()); ?>

</div>

<div class="mt-4">
    <a href="<?php echo e(route('documents.index')); ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Retour aux domaines
    </a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('hide');
                setTimeout(() => {
                    alert.remove();
                }, 400);
            }, 4000);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/documents/domaine/index.blade.php ENDPATH**/ ?>
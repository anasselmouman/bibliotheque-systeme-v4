<?php $__env->startSection('title', 'Documents du domaine'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .domain-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .domain-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-color);
        margin: 0;
    }

    .add-doc-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: var(--primary-color);
        background: white;
        border: 1px solid var(--primary-color);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .add-doc-btn:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-1px);
    }

    .add-doc-btn i {
        font-size: 1rem;
    }

    .filters-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .search-form {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .search-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }

    .filter-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        background-color: white;
        transition: all 0.2s ease;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c63ff' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
    }

    .filter-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        outline: none;
    }

    .documents-table {
        width: 100%;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .documents-table th {
        padding: 1rem;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-muted);
        background: #f8f9fa;
        border-bottom: 1px solid var(--border-color);
    }

    .documents-table td {
        padding: 1rem;
        font-size: 0.875rem;
        border-bottom: 1px solid var(--border-color);
    }

    .documents-table tr:last-child td {
        border-bottom: none;
    }

    .documents-table tr {
        transition: all 0.2s ease;
    }

    .documents-table tr:hover {
        background: #f8f9fa;
        cursor: pointer;
    }

    .document-code {
        font-weight: 600;
        color: var(--text-color);
    }

    .document-title {
        color: var(--primary-color);
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .empty-state-icon {
        font-size: 3rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 1rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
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
<div class="domain-header">
    <h1 class="domain-title">Domaine : <?php echo e($domaine->domaine); ?></h1>
    <a href="<?php echo e(route('documents.create', $domaine->id)); ?>" class="add-doc-btn">
        <i class="bi bi-plus-circle"></i>
        Ajouter un document
    </a>
</div>

<div class="filters-container">
    <form method="GET" action="<?php echo e(route('domaine.index', $domaine->id)); ?>" class="search-form">
        <i class="bi bi-search search-icon"></i>
        <input type="text" 
               name="search" 
               class="search-input"
               placeholder="Rechercher par titre ou code"
               value="<?php echo e(request('search')); ?>">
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
                        <td class="document-title"><?php echo e($doc->titre); ?></td>
                        <td><?php echo e($doc->theme->theme ?? '-'); ?></td>
                        <td><?php echo e($doc->auteur); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="mt-4">
    <a href="<?php echo e(route('documents.index')); ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Retour aux domaines
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/documents/domaine/index.blade.php ENDPATH**/ ?>
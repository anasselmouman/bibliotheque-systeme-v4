<?php $__env->startSection('title', 'Documents'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .domaines-container {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .domaines-scroll {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 0.5rem;
        scrollbar-width: thin;
        scrollbar-color: var(--border-color) transparent;
    }

    .domaines-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .domaines-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .domaines-scroll::-webkit-scrollbar-thumb {
        background-color: var(--border-color);
        border-radius: 3px;
    }

    .domaine-btn {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: #4a6cf7;
        background: white;
        border: 2px solid #4a6cf7;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .domaine-btn:hover {
        background: #4a6cf7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .domaine-btn.active {
        background: #4a6cf7;
        color: white;
        border-color: #4a6cf7;
    }

    .domaine-btn:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-header h1 {
        font-size: 1.5rem;
        margin: 0;
        color: var(--text-color);
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        text-decoration: none;
        position: relative;
        border: 2px solid transparent;
    }

    .action-btn i {
        font-size: 1rem;
    }

    .action-btn-primary {
        background: #4a6cf7;
        color: white;
        border-color: #4a6cf7;
    }

    .action-btn-primary:hover {
        background: #3a5ce5;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .action-btn-primary:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .search-container {
        margin-bottom: 2rem;
    }

    .search-form {
        display: flex;
        gap: 1rem;
        max-width: 600px;
    }

    .search-input {
        flex: 1;
        padding: 0.75rem 1rem;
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

    .search-btn {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        background: #4a6cf7;
        color: white;
        border: 2px solid #4a6cf7;
        transition: all 0.2s ease;
        position: relative;
    }

    .search-btn:hover {
        background: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .search-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .documents-table {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: #f8f9fa;
        border-bottom: 1px solid var(--border-color);
        padding: 1rem;
        font-weight: 600;
        color: var(--text-color);
        font-size: 0.875rem;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
        cursor: pointer;
    }

    .table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.875rem;
    }

    .table tbody td:first-child {
        font-weight: 500;
        color: var(--text-color);
    }

    .table tbody td:nth-child(2) {
        color: var(--primary-color);
        font-weight: 500;
    }

    .alert {
        margin-bottom: 2rem;
        padding: 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: rgba(76, 175, 80, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(76, 175, 80, 0.2);
    }

    .alert i {
        font-size: 1.25rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <?php echo e(session('success')); ?>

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
                <td><?php echo e($Doc->titre); ?></td>
                <td><?php echo e($Doc->domaine->domaine); ?></td>
                <td><?php echo e($Doc->auteur); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/documents/index.blade.php ENDPATH**/ ?>
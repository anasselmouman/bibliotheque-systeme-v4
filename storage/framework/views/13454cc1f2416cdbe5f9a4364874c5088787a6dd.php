<?php $__env->startSection('title', 'Document Details'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .document-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .document-header h1 {
        font-size: 1.5rem;
        margin: 0;
        color: var(--text-color);
    }

    .document-header h1 span {
        color: var(--primary-color);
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

    .action-btn-warning {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
    }

    .action-btn-warning:hover {
        background: #ffca2c;
        color: #212529;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
    }

    .action-btn-warning:active {
        transform: translateY(0);
        background: #ffc107;
        box-shadow: none;
    }

    .action-btn-danger {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }

    .action-btn-danger:hover {
        background: #c82333;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }

    .action-btn-danger:active {
        transform: translateY(0);
        background: #dc3545;
        box-shadow: none;
    }

    .action-btn-info {
        background: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }

    .action-btn-info:hover {
        background: #138496;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(23, 162, 184, 0.3);
    }

    .action-btn-info:active {
        transform: translateY(0);
        background: #17a2b8;
        box-shadow: none;
    }

    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
    }

    .info-value {
        font-size: 0.875rem;
        color: var(--text-color);
        font-weight: 500;
    }

    .section-header {
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--text-color);
    }

    .exemplaires-table {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 2rem;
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

    .table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.875rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-badge-success {
        background: rgba(76, 175, 80, 0.1);
        color: var(--success-color);
    }

    .status-badge-danger {
        background: rgba(244, 67, 54, 0.1);
        color: var(--danger-color);
    }

    .add-exemplaire-form {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1rem;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-input {
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        outline: none;
    }

    .form-input-error {
        border-color: var(--danger-color);
    }

    .error-message {
        font-size: 0.75rem;
        color: var(--danger-color);
    }

    .submit-btn {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        background: #4a6cf7;
        color: white;
        border: 2px solid #4a6cf7;
        transition: all 0.2s ease;
        position: relative;
        cursor: pointer;
    }

    .submit-btn:hover {
        background: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .submit-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: #4a6cf7;
        background: white;
        border: 2px solid #4a6cf7;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .back-btn:hover {
        background: #4a6cf7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .back-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .back-btn i {
        font-size: 1rem;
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

<div class="document-header">
    <h1>Document: <span><?php echo e($document->titre); ?></span></h1>
    <div class="action-buttons">
        <a href="<?php echo e(route('documents.edit', ['codeDoc' => $document->codeDoc, 'domain' => $document->id_domaine])); ?>" 
           class="action-btn action-btn-warning">
            <i class="bi bi-pencil"></i>
            Modifier
        </a>
        <form action="<?php echo e(route('documents.destroy', $document->codeDoc)); ?>" 
              method="POST" 
              style="display:inline-block;" 
              onsubmit="return confirm('Supprimer ce document ?')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="action-btn action-btn-danger">
                <i class="bi bi-trash"></i>
                Supprimer
            </button>
        </form>
    </div>
</div>

<div class="info-card">
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Code</span>
            <span class="info-value"><?php echo e($document->codeDoc); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Type</span>
            <span class="info-value"><?php echo e($document->type); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Auteur</span>
            <span class="info-value"><?php echo e($document->auteur); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Éditeur</span>
            <span class="info-value"><?php echo e($document->editeur); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Collection</span>
            <span class="info-value"><?php echo e($document->collection); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Domaine</span>
            <span class="info-value"><?php echo e($document->domaine->domaine ?? '-'); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Thème</span>
            <span class="info-value"><?php echo e($document->theme->theme ?? '-'); ?></span>
        </div>
    </div>
</div>

<a href="<?php echo e(route('reservations.index', ['codeDoc' => $document->codeDoc])); ?>" 
   class="action-btn action-btn-info mb-4">
    <i class="bi bi-book"></i>
    Voir les réservations
</a>

<h3 class="section-header">Exemplaires associés</h3>

<?php if($document->exemplaires->isEmpty()): ?>
    <p>Aucun exemplaire trouvé.</p>
<?php else: ?>
    <div class="exemplaires-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Numéro d'inventaire</th>
                    <th>Disponibilité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $document->exemplaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($ex->inv); ?></td>
                        <td>
                            <?php if($ex->disponible): ?>
                                <span class="status-badge status-badge-success">Disponible</span>
                            <?php else: ?>
                                <span class="status-badge status-badge-danger">Indisponible</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?php echo e(route('exemplaires.destroy', $ex->inv)); ?>" 
                                  method="POST" 
                                  onsubmit="return confirm('Supprimer cet exemplaire ?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="action-btn action-btn-danger">
                                    <i class="bi bi-trash"></i>
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="add-exemplaire-form">
    <h4 class="section-header">Ajouter un exemplaire</h4>
    <form method="POST" action="<?php echo e(route('exemplaires.store', $document->codeDoc)); ?>" class="form-grid">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="inv" class="form-label">Numéro d'inventaire</label>
            <input type="number" 
                   name="inv" 
                   id="inv" 
                   class="form-input <?php $__errorArgs = ['inv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> form-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                   required>
            <?php $__errorArgs = ['inv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="error-message"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <button type="submit" class="submit-btn">Ajouter</button>
    </form>
</div>

<a href="<?php echo e(url()->previous()); ?>" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    Retour
</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/documents/show.blade.php ENDPATH**/ ?>
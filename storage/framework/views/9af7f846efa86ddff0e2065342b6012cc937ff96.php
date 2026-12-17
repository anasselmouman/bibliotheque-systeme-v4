<?php $__env->startSection('title', 'Détails de l\'utilisateur'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .user-profile {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
    }

    .user-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border-color);
    }

    .user-avatar {
        width: 100px;
        height: 100px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 500;
    }

    .user-info h1 {
        font-size: 1.5rem;
        margin: 0 0 0.5rem 0;
        color: var(--text-color);
    }

    .user-type {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        gap: 0.5rem;
    }

    .user-type.admin {
        background: rgba(108, 99, 255, 0.1);
        color: var(--primary-color);
    }

    .user-type.employe {
        background: rgba(76, 175, 80, 0.1);
        color: var(--success-color);
    }

    .user-type.etudiant {
        background: rgba(33, 150, 243, 0.1);
        color: #2196f3;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .info-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1.5rem;
    }

    .info-section h2 {
        font-size: 1.1rem;
        margin: 0 0 1rem 0;
        color: var(--text-color);
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #6c757d;
        font-weight: 500;
    }

    .info-value {
        font-weight: 500;
        color: var(--text-color);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .status-badge.active {
        background: rgba(76, 175, 80, 0.1);
        color: var(--success-color);
    }

    .status-badge.inactive {
        background: rgba(244, 67, 54, 0.1);
        color: var(--danger-color);
    }

    .actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border-color);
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

    .action-btn-secondary {
        background: #f8f9fa;
        color: #4a6cf7;
        border-color: #4a6cf7;
    }

    .action-btn-secondary:hover {
        background: #e9ecef;
        color: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.2);
    }

    .action-btn-secondary:active {
        transform: translateY(0);
        background: #f8f9fa;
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
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success" role="alert">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="user-profile">
        <div class="user-header">
            <div class="user-avatar">
                <?php echo e(strtoupper(substr($utilisateur->prenom, 0, 1))); ?>

            </div>
            <div class="user-info">
                <h1><?php echo e($utilisateur->prenom); ?> <?php echo e($utilisateur->nom); ?></h1>
                <div class="user-type <?php echo e($utilisateur->type); ?>">
                    <i class="bi <?php echo e($utilisateur->type == 'admin' ? 'bi-shield-fill' : ($utilisateur->type == 'employe' ? 'bi-person-badge-fill' : 'bi-mortarboard-fill')); ?>"></i>
                    <?php echo e(ucfirst($utilisateur->type)); ?>

                </div>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-section">
                <h2>Informations de base</h2>
                <div class="info-item">
                    <span class="info-label">Code</span>
                    <span class="info-value"><?php echo e($utilisateur->codeUtil); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">CIN</span>
                    <span class="info-value"><?php echo e($utilisateur->cin); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone</span>
                    <span class="info-value"><?php echo e($utilisateur->tel ?? '-'); ?></span>
                </div>
            </div>

            <?php if($utilisateur->type === 'employe' && $details): ?>
            <div class="info-section">
                <h2>Informations Employé</h2>
                <div class="info-item">
                    <span class="info-label">DOTI</span>
                    <span class="info-value"><?php echo e($details->doti ?? '-'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Département</span>
                    <span class="info-value"><?php echo e($details->departement->departement ?? '-'); ?></span>
                </div>
            </div>
            <?php elseif($utilisateur->type === 'etudiant' && $details): ?>
            <div class="info-section">
                <h2>Informations Étudiant</h2>
                <div class="info-item">
                    <span class="info-label">Filière</span>
                    <span class="info-value"><?php echo e($details->filier->filier ?? '-'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Statut</span>
                    <span class="status-badge <?php echo e($details->active ? 'active' : 'inactive'); ?>">
                        <?php echo e($details->active ? 'Actif' : 'Inactif'); ?>

                    </span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="actions">
            <a href="<?php echo e(route('reservations.index', ['codeUtil' => $utilisateur->codeUtil])); ?>" class="action-btn action-btn-primary">
                <i class="bi bi-book"></i>
                Voir les réservations
            </a>

            <?php if($utilisateur->type !== 'admin'): ?>
                <a href="<?php echo e(route('utilisateurs.edit', $utilisateur->codeUtil)); ?>" class="action-btn action-btn-secondary">
                    <i class="bi bi-pencil"></i>
                    Modifier
                </a>

                <form action="<?php echo e(route('utilisateurs.destroy', $utilisateur->codeUtil)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="action-btn action-btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </button>
                </form>
            <?php endif; ?>

            <a href="<?php echo e(route('utilisateurs.index')); ?>" class="action-btn action-btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/utilisateurs/show.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Détails de l\'utilisateur'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/admin/modern-users.css')); ?>">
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

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/utilisateurs/show.blade.php ENDPATH**/ ?>
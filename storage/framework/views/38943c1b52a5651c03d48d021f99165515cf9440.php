<?php $__env->startSection('title', 'Détail de la réservation'); ?>

<?php $__env->startSection('content'); ?>
<div class="reservation-details">
    <div class="reservation-header">
        <h1>Détail de la réservation</h1>
    </div>

    <div class="reservation-card">
        <div class="reservation-section">
            <div class="section-header">
                <i class="bi bi-book"></i>
                <h2>Document</h2>
            </div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Code</span>
                    <span class="info-value"><?php echo e($reservation->document->codeDoc); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Titre</span>
                    <span class="info-value"><?php echo e($reservation->document->titre); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Domaine</span>
                    <span class="info-value"><?php echo e($reservation->document->domaine->domaine ?? '-'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Thème</span>
                    <span class="info-value"><?php echo e($reservation->document->theme->theme ?? '-'); ?></span>
                </div>
            </div>
        </div>

        <div class="reservation-section">
            <div class="section-header">
                <i class="bi bi-person"></i>
                <h2>Utilisateur</h2>
            </div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Code</span>
                    <span class="info-value"><?php echo e($reservation->utilisateur->codeUtil); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nom</span>
                    <span class="info-value"><?php echo e($reservation->utilisateur->nom); ?> <?php echo e($reservation->utilisateur->prenom); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">CIN</span>
                    <span class="info-value"><?php echo e($reservation->utilisateur->cin); ?></span>
                </div>
                <?php if($reservation->utilisateur->type === 'etudiant' && $reservation->utilisateur->etudiant): ?>
                    <div class="info-row">
                        <span class="info-label">Filière</span>
                        <span class="info-value"><?php echo e($reservation->utilisateur->etudiant->filier->filier ?? '-'); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="reservation-section">
            <div class="section-header">
                <i class="bi bi-calendar"></i>
                <h2>Réservation</h2>
            </div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Date d'emprunt</span>
                    <span class="info-value"><?php echo e($reservation->dateEmp); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">État</span>
                    <span class="info-value status-badge status-<?php echo e($reservation->etat); ?>">
                        <?php echo e(ucfirst($reservation->etat)); ?>

                    </span>
                </div>
            </div>
        </div>

        <?php if($reservation->etat === 'reserve'): ?>
            <div class="reservation-section">
                <div class="section-header">
                    <i class="bi bi-check-circle"></i>
                    <h2>Confirmer la réservation</h2>
                </div>
                <div class="section-content">
                    <form method="POST" action="<?php echo e(route('reservations.confirmer')); ?>" class="confirmation-form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="codeDoc" value="<?php echo e($reservation->codeDoc); ?>">
                        <input type="hidden" name="codeUtil" value="<?php echo e($reservation->codeUtil); ?>">
                        <input type="hidden" name="dateEmp" value="<?php echo e($reservation->dateEmp); ?>">

                        <div class="form-group">
                            <label for="inv">Choisir un exemplaire disponible</label>
                            <select name="inv" id="inv" class="form-select" required>
                                <option value="">-- Sélectionner --</option>
                                <?php $__currentLoopData = $exemplairesDispos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($ex->inv); ?>"><?php echo e($ex->inv); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['inv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="error-message"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg"></i>
                                Confirmer
                            </button>
                            <form method="POST" action="<?php echo e(route('reservations.rejeter')); ?>" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter cette réservation ?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="codeDoc" value="<?php echo e($reservation->codeDoc); ?>">
                                <input type="hidden" name="codeUtil" value="<?php echo e($reservation->codeUtil); ?>">
                                <input type="hidden" name="dateEmp" value="<?php echo e($reservation->dateEmp); ?>">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-lg"></i>
                                    Rejeter
                                </button>
                            </form>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Cette réservation est déjà <strong><?php echo e($reservation->etat); ?></strong>.
            </div>
        <?php endif; ?>

        <div class="action-buttons">
            <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>
</div>

<style>
    .reservation-details {
        padding: 2rem;
        position: relative;
    }

    .reservation-header {
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .reservation-header h1 {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--text-color);
    }

    .reservation-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .reservation-section {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .reservation-section:last-child {
        border-bottom: none;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .section-header i {
        font-size: 1.25rem;
        color: var(--primary-color);
    }

    .section-header h2 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-color);
        margin: 0;
    }

    .section-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .info-row {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-label {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .info-value {
        font-size: 1rem;
        color: var(--text-color);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .status-reserve {
        background: #e3f2fd;
        color: #1976d2;
    }

    .status-emprunte {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-rejete {
        background: #ffebee;
        color: #c62828;
    }

    .confirmation-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-select {
        padding: 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        color: var(--text-color);
        background-color: white;
        transition: all 0.2s ease;
    }

    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(var(--primary-rgb), 0.1);
        outline: none;
    }

    .error-message {
        font-size: 0.75rem;
        color: var(--danger-color);
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
        border: 2px solid transparent;
        cursor: pointer;
    }

    .btn i {
        font-size: 1rem;
    }

    .btn-success {
        background: #4a6cf7;
        color: white;
        border-color: #4a6cf7;
    }

    .btn-success:hover {
        background: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .btn-success:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }

    .btn-danger:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }

    .btn-danger:active {
        transform: translateY(0);
        background: #dc3545;
        box-shadow: none;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
    }

    .btn-secondary:active {
        transform: translateY(0);
        background: #6c757d;
        box-shadow: none;
    }

    .alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
    }

    .alert-info {
        background: #e3f2fd;
        color: #1976d2;
    }

    .alert i {
        font-size: 1.25rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/reservations/show.blade.php ENDPATH**/ ?>
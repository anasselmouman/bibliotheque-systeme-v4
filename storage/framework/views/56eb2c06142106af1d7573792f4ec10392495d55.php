<?php $__env->startSection('title', 'Détail de la réservation'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/admin/reservations/show.css')); ?>">
<?php $__env->stopSection(); ?>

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

                        <div class="action-buttons d-inline">
                            <button type="submit" class="btn btn-success d-inline">
                                <i class="bi bi-check-lg"></i>
                                Confirmer
                            </button>
                        </div>
                    </form>
                    
                    <form method="POST" action="<?php echo e(route('reservations.rejeter')); ?>" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter cette réservation ?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="codeDoc" value="<?php echo e($reservation->codeDoc); ?>">
                        <input type="hidden" name="codeUtil" value="<?php echo e($reservation->codeUtil); ?>">
                        <input type="hidden" name="dateEmp" value="<?php echo e($reservation->dateEmp); ?>">
                        <button type="submit" class="btn btn-danger d-inline">
                            <i class="bi bi-x-lg"></i>
                            Rejeter
                        </button>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/admin/reservations/show.blade.php ENDPATH**/ ?>
<div class="reservations-card">
    <div class="reservations-table">
        <div class="table-header">
            <div class="header-cell">Utilisateur</div>
            <div class="header-cell">Document</div>
            <div class="header-cell">Date de réservation</div>
            <div class="header-cell">Actions</div>
        </div>

        <div class="table-body">
            <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="table-row">
                    <div class="table-cell">
                        <div class="user-info">
                            <div class="user-code"><?php echo e($reservation->codeUtil); ?></div>
                            <div class="user-name">
                                <?php echo e($reservation->utilisateur->nom ?? '-'); ?> <?php echo e($reservation->utilisateur->prenom ?? ''); ?>

                            </div>
                            <div class="user-cin">
                                <i class="bi bi-person-badge"></i>
                                <?php echo e($reservation->utilisateur->cin ?? '-'); ?>

                            </div>
                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="document-info">
                            <div class="document-code"><?php echo e($reservation->codeDoc); ?></div>
                            <div class="document-title"><?php echo e($reservation->document->titre ?? 'Titre inconnu'); ?></div>
                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="date-info">
                            <i class="bi bi-calendar"></i>
                            <?php echo e($reservation->dateEmp); ?>

                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="action-buttons">
                            <a href="/admin/reservations/<?php echo e($reservation->codeDoc); ?>/<?php echo e($reservation->codeUtil); ?>/<?php echo e(urlencode($reservation->dateEmp)); ?>" 
                               class="btn btn-primary">
                                <i class="bi bi-eye"></i>
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Aucune réservation trouvée</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/admin/reservations/_attente.blade.php ENDPATH**/ ?>
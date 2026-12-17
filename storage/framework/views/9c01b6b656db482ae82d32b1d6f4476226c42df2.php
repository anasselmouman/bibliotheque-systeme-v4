<div class="borrowed-reservations">
    <div class="reservations-card">
        <div class="reservations-table">
            <div class="table-header">
                <div class="header-cell">Utilisateur</div>
                <div class="header-cell">Document</div>
                <div class="header-cell">Date d'emprunt</div>
                <div class="header-cell">Action</div>
            </div>

            <div class="table-body">
                <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="user-info">
                                <div class="user-code"><?php echo e($reservation->codeUtil); ?></div>
                                <div class="user-name"><?php echo e($reservation->utilisateur->nom ?? '-'); ?> <?php echo e($reservation->utilisateur->prenom ?? ''); ?></div>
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
                                <div class="document-inv">
                                    <i class="bi bi-book"></i>
                                    INV : <?php echo e($reservation->inv ?? '-'); ?>

                                </div>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="date-info">
                                <i class="bi bi-calendar"></i>
                                <?php echo e($reservation->dateEmp ?? '-'); ?>

                            </div>
                        </div>
                        <div class="table-cell">
                            <form method="POST" action="<?php echo e(route('reservations.retourner')); ?>" onsubmit="return confirm('Êtes-vous sûr de vouloir marquer ce document comme retourné ?');" class="return-form">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="codeDoc" value="<?php echo e($reservation->codeDoc); ?>">
                                <input type="hidden" name="codeUtil" value="<?php echo e($reservation->codeUtil); ?>">
                                <input type="hidden" name="dateEmp" value="<?php echo e($reservation->dateEmp); ?>">
                                <button type="submit" class="btn btn-primary <?php echo e(\Carbon\Carbon::parse($reservation->dateEmp)->diffInDays(now()) > 7 ? 'btn-overdue' : ''); ?>">
                                    <i class="bi bi-arrow-return-left"></i>
                                    Retourner
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun emprunt en cours</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/admin/reservations/_empruntes.blade.php ENDPATH**/ ?>
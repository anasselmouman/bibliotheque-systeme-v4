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
                                <button type="submit" class="btn btn-primary">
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

<style>
    .borrowed-reservations {
        padding: 1.5rem;
    }

    .reservations-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .reservations-table {
        display: flex;
        flex-direction: column;
    }

    .table-header {
        display: grid;
        grid-template-columns: 2fr 2fr 1fr 1fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        background: var(--light-bg);
        border-bottom: 1px solid var(--border-color);
    }

    .header-cell {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-body {
        display: flex;
        flex-direction: column;
    }

    .table-row {
        display: grid;
        grid-template-columns: 2fr 2fr 1fr 1fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.2s ease;
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .table-row:hover {
        background-color: var(--hover-bg);
    }

    .table-cell {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .user-info, .document-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .user-code, .document-code {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-color);
    }

    .user-name, .document-title {
        font-size: 1rem;
        color: var(--primary-color);
    }

    .user-cin, .document-inv {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .date-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-color);
    }

    .return-form {
        display: flex;
        align-items: center;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .btn-primary {
        background: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: var(--primary-hover-color);
    }

    .btn i {
        font-size: 1rem;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 1.5rem;
        text-align: center;
    }

    .empty-state i {
        font-size: 2.5rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }

    .empty-state p {
        font-size: 1rem;
        color: var(--text-muted);
        margin: 0;
    }
</style>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/reservations/_empruntes.blade.php ENDPATH**/ ?>
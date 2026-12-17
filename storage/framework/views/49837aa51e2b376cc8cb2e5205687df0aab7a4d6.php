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

<style>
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
        padding: 1.25rem 1.5rem;
        background: #f8f9fa;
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
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        transition: all 0.2s ease;
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .table-row:hover {
        background: #f8f9fa;
    }

    .table-cell {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .user-info, .document-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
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

    .user-cin, .date-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .user-cin i, .date-info i {
        font-size: 1rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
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
        text-decoration: none;
    }

    .btn-primary {
        background: #4a6cf7;
        color: white;
        border: 2px solid #4a6cf7;
    }

    .btn-primary:hover {
        background: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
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
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/reservations/_attente.blade.php ENDPATH**/ ?>
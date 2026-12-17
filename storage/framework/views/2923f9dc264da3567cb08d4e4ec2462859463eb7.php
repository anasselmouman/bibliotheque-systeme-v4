<div class="history-reservations">
    <div class="reservations-card">
        <div class="filter-section">
            <div class="filter-options">
                <label class="filter-checkbox">
                    <input type="checkbox" id="filter-rejete" checked>
                    <span class="filter-label">Rejetées</span>
                </label>
                <label class="filter-checkbox">
                    <input type="checkbox" id="filter-retourne" checked>
                    <span class="filter-label">Retournées</span>
                </label>
            </div>
        </div>
        <div class="reservations-table">
            <div class="table-header">
                <div class="header-cell">Document</div>
                <div class="header-cell">Utilisateur</div>
                <div class="header-cell">Type</div>
                <div class="header-cell">Statut</div>
                <div class="header-cell">Dates</div>
            </div>

            <div class="table-body">
                <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="document-info">
                                <a href="<?php echo e(url('/admin/documents/' . $reservation->codeDoc)); ?>" class="document-link">
                                    <div class="document-code"><?php echo e($reservation->codeDoc); ?></div>
                                    <div class="document-title"><?php echo e($reservation->document->titre ?? 'N/A'); ?></div>
                                    <?php if($reservation->etat !== 'rejete'): ?>
                                        <div class="document-inv">
                                            <i class="bi bi-book"></i>
                                            INV : <?php echo e($reservation->inv ?? '-'); ?>

                                        </div>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="user-info">
                                <a href="<?php echo e(url('/admin/utilisateurs/' . $reservation->codeUtil)); ?>" class="user-link">
                                    <div class="user-code"><?php echo e($reservation->codeUtil); ?></div>
                                    <div class="user-name"><?php echo e($reservation->utilisateur->nom ?? '-'); ?> <?php echo e($reservation->utilisateur->prenom ?? ''); ?></div>
                                </a>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="type-badge type-<?php echo e($reservation->utilisateur->type ?? 'unknown'); ?>">
                                <?php echo e(ucfirst($reservation->utilisateur->type ?? '-')); ?>

                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="status-badge status-<?php echo e($reservation->etat); ?>">
                                <?php echo e(ucfirst($reservation->etat)); ?>

                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="dates-info">
                                <div class="date-row">
                                    <i class="bi bi-calendar-check"></i>
                                    <span><?php echo e(\Carbon\Carbon::parse($reservation->dateEmp)->format('d/m/Y')); ?></span>
                                </div>
                                <div class="date-row">
                                    <i class="bi bi-calendar-x"></i>
                                    <span><?php echo e($reservation->dateRetour ? \Carbon\Carbon::parse($reservation->dateRetour)->format('d/m/Y') : '-'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <i class="bi bi-clock-history"></i>
                        <p>Aucun historique trouvé</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .history-reservations {
        padding: 1.5rem;
    }

    .filter-section {
        padding: 1rem 1.5rem;
        background: var(--light-bg);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .filter-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-options {
        display: flex;
        gap: 1.5rem;
        background: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .filter-checkbox {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .filter-checkbox:hover {
        background: var(--hover-bg);
    }

    .filter-checkbox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        cursor: pointer;
        border: 2px solid var(--border-color);
        border-radius: 4px;
        transition: all 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
        position: relative;
    }

    .filter-checkbox input[type="checkbox"]:checked {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    .filter-checkbox input[type="checkbox"]:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 12px;
    }

    #filter-rejete:checked {
        background: #c62828 !important;
        border-color: #c62828 !important;
    }

    #filter-retourne:checked {
        background: #2e7d32 !important;
        border-color: #2e7d32 !important;
    }

    .filter-checkbox:hover input[type="checkbox"] {
        border-color: var(--primary-color);
    }

    #filter-rejete:hover:not(:checked) {
        border-color: #c62828 !important;
    }

    #filter-retourne:hover:not(:checked) {
        border-color: #2e7d32 !important;
    }

    .filter-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-color);
        transition: color 0.2s ease;
    }

    .filter-checkbox:hover .filter-label {
        color: var(--primary-color);
    }

    #filter-rejete:checked + .filter-label {
        color: #c62828;
    }

    #filter-retourne:checked + .filter-label {
        color: #2e7d32;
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
        grid-template-columns: 2fr 2fr 1fr 1fr 1.5fr;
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
        grid-template-columns: 2fr 2fr 1fr 1fr 1.5fr;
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

    .document-info, .user-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .document-link, .user-link {
        text-decoration: none;
        color: inherit;
    }

    .document-link:hover, .user-link:hover {
        color: var(--primary-color);
    }

    .document-code, .user-code {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-color);
    }

    .document-title, .user-name {
        font-size: 1rem;
        color: var(--text-color);
    }

    .document-inv {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .type-badge, .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .type-badge {
        background: var(--light-bg);
        color: var(--text-color);
    }

    .type-etudiant {
        background: #e3f2fd;
        color: #1976d2;
    }

    .type-employe {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .type-admin {
        background: #fff3e0;
        color: #e65100;
    }

    .status-badge {
        background: var(--light-bg);
        color: var(--text-color);
    }

    .status-retourne {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-rejete {
        background: #ffebee;
        color: #c62828;
    }

    .dates-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .date-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-color);
    }

    .date-row i {
        font-size: 1rem;
        color: var(--text-muted);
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterRejete = document.getElementById('filter-rejete');
    const filterRetourne = document.getElementById('filter-retourne');
    const tableRows = document.querySelectorAll('.table-row');

    function filterReservations() {
        const showRejete = filterRejete.checked;
        const showRetourne = filterRetourne.checked;

        // Prevent both checkboxes from being unchecked
        if (!showRejete && !showRetourne) {
            // If both are unchecked, recheck the one that was just unchecked
            if (filterRejete === document.activeElement) {
                filterRetourne.checked = true;
            } else {
                filterRejete.checked = true;
            }
            // Continue with filtering after rechecking
            filterReservations();
            return;
        }

        // Reset all rows to be visible first
        tableRows.forEach(row => {
            row.style.display = 'grid';
        });

        // Then hide rows based on the filter
        tableRows.forEach(row => {
            const statusBadge = row.querySelector('.status-badge');
            const status = statusBadge.classList.contains('status-rejete') ? 'rejete' : 
                          statusBadge.classList.contains('status-retourne') ? 'retourne' : '';

            if ((status === 'rejete' && !showRejete) || (status === 'retourne' && !showRetourne)) {
                row.style.display = 'none';
            }
        });

        // Check if all rows are hidden
        const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
        const emptyState = document.querySelector('.empty-state');
        
        if (visibleRows.length === 0) {
            if (!emptyState) {
                const emptyStateHtml = `
                    <div class="empty-state">
                        <i class="bi bi-clock-history"></i>
                        <p>Aucun historique trouvé</p>
                    </div>
                `;
                document.querySelector('.table-body').innerHTML = emptyStateHtml;
            }
        } else if (emptyState) {
            emptyState.remove();
        }
    }

    filterRejete.addEventListener('change', filterReservations);
    filterRetourne.addEventListener('change', filterReservations);
});
</script>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/reservations/_historique.blade.php ENDPATH**/ ?>
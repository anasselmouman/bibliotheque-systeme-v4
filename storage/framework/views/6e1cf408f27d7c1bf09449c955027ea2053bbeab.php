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


<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterRejete = document.getElementById('filter-rejete');
    const filterRetourne = document.getElementById('filter-retourne');
    const tableRows = document.querySelectorAll('.table-row');

    // Function to check if reservations of a specific type exist
    function hasReservationsOfType(type) {
        return Array.from(tableRows).some(row => {
            const statusBadge = row.querySelector('.status-badge');
            return statusBadge.classList.contains(`status-${type}`);
        });
    }

    // Initialize checkbox states
    const hasRejete = hasReservationsOfType('rejete');
    const hasRetourne = hasReservationsOfType('retourne');

    // Disable checkboxes if no corresponding reservations exist
    if (!hasRejete) {
        filterRejete.disabled = true;
        filterRejete.checked = false;
    }
    if (!hasRetourne) {
        filterRetourne.disabled = true;
        filterRetourne.checked = false;
    }

    function filterReservations() {
        const showRejete = filterRejete.checked;
        const showRetourne = filterRetourne.checked;

        // Only proceed if at least one checkbox is enabled and checked
        if (!showRejete && !showRetourne) {
            if (filterRejete === document.activeElement && !filterRejete.disabled) {
                filterRetourne.checked = true;
            } else if (!filterRetourne.disabled) {
                filterRejete.checked = true;
            }
            filterReservations();
            return;
        }

        tableRows.forEach(row => {
            row.style.display = 'grid';
        });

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
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/admin/reservations/_historique.blade.php ENDPATH**/ ?>
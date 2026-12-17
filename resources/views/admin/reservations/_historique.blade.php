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
                @forelse($reservations as $reservation)
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="document-info">
                                <a href="{{ url('/admin/documents/' . $reservation->codeDoc) }}" class="document-link">
                                    <div class="document-code">{{ $reservation->codeDoc }}</div>
                                    <div class="document-title">{{ $reservation->document->titre ?? 'N/A' }}</div>
                                    @if($reservation->etat !== 'rejete')
                                        <div class="document-inv">
                                            <i class="bi bi-book"></i>
                                            INV : {{ $reservation->inv ?? '-' }}
                                        </div>
                                    @endif
                                </a>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="user-info">
                                <a href="{{ url('/admin/utilisateurs/' . $reservation->codeUtil) }}" class="user-link">
                                    <div class="user-code">{{ $reservation->codeUtil }}</div>
                                    <div class="user-name">{{ $reservation->utilisateur->nom ?? '-' }} {{ $reservation->utilisateur->prenom ?? '' }}</div>
                                </a>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="type-badge type-{{ $reservation->utilisateur->type ?? 'unknown' }}">
                                {{ ucfirst($reservation->utilisateur->type ?? '-') }}
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="status-badge status-{{ $reservation->etat }}">
                                {{ ucfirst($reservation->etat) }}
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="dates-info">
                                <div class="date-row">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>{{ \Carbon\Carbon::parse($reservation->dateEmp)->format('d/m/Y') }}</span>
                                </div>
                                <div class="date-row">
                                    <i class="bi bi-calendar-x"></i>
                                    <span>{{ $reservation->dateRetour ? \Carbon\Carbon::parse($reservation->dateRetour)->format('d/m/Y') : '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-clock-history"></i>
                        <p>Aucun historique trouvé</p>
                    </div>
                @endforelse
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

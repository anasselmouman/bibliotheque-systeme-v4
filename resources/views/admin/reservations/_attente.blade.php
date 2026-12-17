<div class="reservations-card">
    <div class="reservations-table">
        <div class="table-header">
            <div class="header-cell">Utilisateur</div>
            <div class="header-cell">Document</div>
            <div class="header-cell">Date de réservation</div>
            <div class="header-cell">Actions</div>
        </div>

        <div class="table-body">
            @forelse($reservations as $reservation)
                <div class="table-row">
                    <div class="table-cell">
                        <div class="user-info">
                            <div class="user-code">{{ $reservation->codeUtil }}</div>
                            <div class="user-name">
                                {{ $reservation->utilisateur->nom ?? '-' }} {{ $reservation->utilisateur->prenom ?? '' }}
                            </div>
                            <div class="user-cin">
                                <i class="bi bi-person-badge"></i>
                                {{ $reservation->utilisateur->cin ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="document-info">
                            <div class="document-code">{{ $reservation->codeDoc }}</div>
                            <div class="document-title">{{ $reservation->document->titre ?? 'Titre inconnu' }}</div>
                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="date-info">
                            <i class="bi bi-calendar"></i>
                            {{ $reservation->dateEmp }}
                        </div>
                    </div>
                    <div class="table-cell">
                        <div class="action-buttons">
                            <a href="/admin/reservations/{{ $reservation->codeDoc }}/{{ $reservation->codeUtil }}/{{ urlencode($reservation->dateEmp) }}" 
                               class="btn btn-primary">
                                <i class="bi bi-eye"></i>
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Aucune réservation trouvée</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

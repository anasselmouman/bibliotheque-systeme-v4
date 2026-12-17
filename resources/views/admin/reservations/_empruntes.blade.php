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
                @forelse($reservations as $reservation)
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="user-info">
                                <div class="user-code">{{ $reservation->codeUtil }}</div>
                                <div class="user-name">{{ $reservation->utilisateur->nom ?? '-' }} {{ $reservation->utilisateur->prenom ?? '' }}</div>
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
                                <div class="document-inv">
                                    <i class="bi bi-book"></i>
                                    INV : {{ $reservation->inv ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="table-cell">
                            <div class="date-info">
                                <i class="bi bi-calendar"></i>
                                {{ $reservation->dateEmp ?? '-' }}
                            </div>
                        </div>
                        <div class="table-cell">
                            <form method="POST" action="{{ route('reservations.retourner') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir marquer ce document comme retourné ?');" class="return-form">
                                @csrf
                                <input type="hidden" name="codeDoc" value="{{ $reservation->codeDoc }}">
                                <input type="hidden" name="codeUtil" value="{{ $reservation->codeUtil }}">
                                <input type="hidden" name="dateEmp" value="{{ $reservation->dateEmp }}">
                                <button type="submit" class="btn btn-primary {{ \Carbon\Carbon::parse($reservation->dateEmp)->diffInDays(now()) > 7 ? 'btn-overdue' : '' }}">
                                    <i class="bi bi-arrow-return-left"></i>
                                    Retourner
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun emprunt en cours</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>


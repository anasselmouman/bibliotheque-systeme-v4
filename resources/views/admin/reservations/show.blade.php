@extends('layouts.modern')

@section('title', 'Détail de la réservation')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin/reservations/show.css') }}">
@endsection

@section('content')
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
                    <span class="info-value">{{ $reservation->document->codeDoc }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Titre</span>
                    <span class="info-value">{{ $reservation->document->titre }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Domaine</span>
                    <span class="info-value">{{ $reservation->document->domaine->domaine ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Thème</span>
                    <span class="info-value">{{ $reservation->document->theme->theme ?? '-' }}</span>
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
                    <span class="info-value">{{ $reservation->utilisateur->codeUtil }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nom</span>
                    <span class="info-value">{{ $reservation->utilisateur->nom }} {{ $reservation->utilisateur->prenom }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">CIN</span>
                    <span class="info-value">{{ $reservation->utilisateur->cin }}</span>
                </div>
                @if($reservation->utilisateur->type === 'etudiant' && $reservation->utilisateur->etudiant)
                    <div class="info-row">
                        <span class="info-label">Filière</span>
                        <span class="info-value">{{ $reservation->utilisateur->etudiant->filier->filier ?? '-' }}</span>
                    </div>
                @endif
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
                    <span class="info-value">{{ $reservation->dateEmp }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">État</span>
                    <span class="info-value status-badge status-{{ $reservation->etat }}">
                        {{ ucfirst($reservation->etat) }}
                    </span>
                </div>
            </div>
        </div>

        @if($reservation->etat === 'reserve')
            <div class="reservation-section">
                <div class="section-header">
                    <i class="bi bi-check-circle"></i>
                    <h2>Confirmer la réservation</h2>
                </div>
                <div class="section-content">
                    <form method="POST" action="{{ route('reservations.confirmer') }}" class="confirmation-form">
                        @csrf
                        <input type="hidden" name="codeDoc" value="{{ $reservation->codeDoc }}">
                        <input type="hidden" name="codeUtil" value="{{ $reservation->codeUtil }}">
                        <input type="hidden" name="dateEmp" value="{{ $reservation->dateEmp }}">

                        <div class="form-group">
                            <label for="inv">Choisir un exemplaire disponible</label>
                            <select name="inv" id="inv" class="form-select" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($exemplairesDispos as $ex)
                                    <option value="{{ $ex->inv }}">{{ $ex->inv }}</option>
                                @endforeach
                            </select>
                            @error('inv')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="action-buttons d-inline">
                            <button type="submit" class="btn btn-success d-inline">
                                <i class="bi bi-check-lg"></i>
                                Confirmer
                            </button>
                        </div>
                    </form>
                    
                    <form method="POST" action="{{ route('reservations.rejeter') }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter cette réservation ?');">
                        @csrf
                        <input type="hidden" name="codeDoc" value="{{ $reservation->codeDoc }}">
                        <input type="hidden" name="codeUtil" value="{{ $reservation->codeUtil }}">
                        <input type="hidden" name="dateEmp" value="{{ $reservation->dateEmp }}">
                        <button type="submit" class="btn btn-danger d-inline">
                            <i class="bi bi-x-lg"></i>
                            Rejeter
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Cette réservation est déjà <strong>{{ $reservation->etat }}</strong>.
            </div>
        @endif

        <div class="action-buttons">
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>
</div>
@endsection

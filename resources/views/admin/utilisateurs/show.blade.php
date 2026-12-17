@extends('layouts.modern')

@section('title', 'Détails de l\'utilisateur')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/modern-users.css') }}">
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <span class="message">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span class="message">{{ session('error') }}</span>
    </div>
@endif

    <div class="user-profile">
        <div class="user-header">
            <div class="user-avatar">
                {{ strtoupper(substr($utilisateur->prenom, 0, 1)) }}
            </div>
            <div class="user-info">
                <h1>{{ $utilisateur->prenom }} {{ $utilisateur->nom }}</h1>
                <div class="user-type {{ $utilisateur->type }}">
                    <i class="bi {{ $utilisateur->type == 'admin' ? 'bi-shield-fill' : ($utilisateur->type == 'employe' ? 'bi-person-badge-fill' : 'bi-mortarboard-fill') }}"></i>
                    {{ ucfirst($utilisateur->type) }}
                </div>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-section">
                <h2>Informations de base</h2>
                <div class="info-item">
                    <span class="info-label">Code</span>
                    <span class="info-value">{{ $utilisateur->codeUtil }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">CIN</span>
                    <span class="info-value">{{ $utilisateur->cin }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone</span>
                    <span class="info-value">{{ $utilisateur->tel ?? '-' }}</span>
                </div>
            </div>

            @if($utilisateur->type === 'employe' && $details)
            <div class="info-section">
                <h2>Informations Employé</h2>
                <div class="info-item">
                    <span class="info-label">DOTI</span>
                    <span class="info-value">{{ $details->doti ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Département</span>
                    <span class="info-value">{{ $details->departement->departement ?? '-' }}</span>
                </div>
            </div>
            @elseif($utilisateur->type === 'etudiant' && $details)
            <div class="info-section">
                <h2>Informations Étudiant</h2>
                <div class="info-item">
                    <span class="info-label">Filière</span>
                    <span class="info-value">{{ $details->filier->filier ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Statut</span>
                    <span class="status-badge {{ $details->active ? 'active' : 'inactive' }}">
                        {{ $details->active ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
            </div>
            @endif
        </div>

        <div class="actions">
            <a href="{{ route('reservations.index', ['codeUtil' => $utilisateur->codeUtil]) }}" class="action-btn action-btn-primary">
                <i class="bi bi-book"></i>
                Voir les réservations
            </a>

            @if($utilisateur->type !== 'admin')
                <a href="{{ route('utilisateurs.edit', $utilisateur->codeUtil) }}" class="action-btn action-btn-secondary">
                    <i class="bi bi-pencil"></i>
                    Modifier
                </a>

                <form action="{{ route('utilisateurs.destroy', $utilisateur->codeUtil) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-btn action-btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </button>
                </form>
            @endif

            <a href="{{ route('utilisateurs.index') }}" class="action-btn action-btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('hide');
                setTimeout(() => {
                    alert.remove();
                }, 400);
            }, 4000);
        });
    });
</script>
@endsection

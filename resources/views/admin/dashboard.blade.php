@extends('layouts.modern')

@section('title', 'Tableau de bord')

@section('page-title', 'Tableau de bord')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/modern-dashboard.css') }}">
@endsection

@section('content')
    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="{{ route('utilisateurs.create') }}" class="quick-action">
            <i class="bi bi-person-plus-fill"></i>
            <span class="quick-action-text">Nouvel utilisateur</span>
        </a>
        <a href="{{ route('documents.index') }}" class="quick-action">
            <i class="bi bi-file-earmark-plus-fill"></i>
            <span class="quick-action-text">Gérer les documents</span>
        </a>
        <a href="{{ route('reservations.index') }}" class="quick-action">
            <i class="bi bi-bookmark-plus-fill"></i>
            <span class="quick-action-text">Gérer les réservations</span>
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="dashboard-stats">
        <a href="{{ route('reservations.index') }}" class="stat-card reservations">
            <div class="stat-icon">
                <i class="bi bi-bookmark-fill"></i>
            </div>
            <div class="stat-title">Réservations actives</div>
            <div class="stat-value">{{ $reservationsCount }}</div>
        </a>

        <a href="{{ route('documents.index') }}" class="stat-card documents">
            <div class="stat-icon">
                <i class="bi bi-book-fill"></i>
            </div>
            <div class="stat-title">Documents disponibles</div>
            <div class="stat-value">{{ $docsCount }}</div>
        </a>

        <a href="{{ route('utilisateurs.index') }}?type=etudiant" class="stat-card students">
            <div class="stat-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="stat-title">Étudiants inscrits</div>
            <div class="stat-value">{{ $etudiantsCount }}</div>
        </a>

        <a href="{{ route('utilisateurs.index') }}?type=employe" class="stat-card employees">
            <div class="stat-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <div class="stat-title">Employés actifs</div>
            <div class="stat-value">{{ $employesCount }}</div>
            <div class="stat-change">
                <span>Total</span>
            </div>
        </a>
    </div>

    <!-- Recent Activity -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">Activité récente</h2>
        </div>

        <div class="activity-list">
            @if(isset($recentReservations) && count($recentReservations))
                @foreach($recentReservations as $reservation)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-bookmark-fill"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">
                                {{ $reservation->user->nom }} {{ $reservation->user->prenom }} a réservé "{{ $reservation->document->titre }}"
                            </div>
                            <div class="activity-meta">
                                <div class="activity-time">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $reservation->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Aucune activité récente</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

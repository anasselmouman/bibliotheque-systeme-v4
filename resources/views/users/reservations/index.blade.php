@extends('layouts.main')

@section('title', 'Mes Réservations')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/user/reservations.css') }}">
@endsection

@section('content')
<div class="books-page">
    @if(session('success'))
        <div class="success-message" id="successMessage">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="books-header">
        <h1 class="books-title">Mes réservations</h1>
    </div>

    <div class="tabs">
        <a href="{{ route('user.reservations', array_merge(request()->query(), ['tab' => 'attente'])) }}"
           class="tab-btn {{ $tab === 'attente' ? 'active' : '' }}">
            En attente
        </a>

        <a href="{{ route('user.reservations', array_merge(request()->query(), ['tab' => 'empruntes'])) }}"
           class="tab-btn {{ $tab === 'empruntes' ? 'active' : '' }}">
            Empruntés
        </a>

        <a href="{{ route('user.reservations', array_merge(request()->query(), ['tab' => 'historique'])) }}"
           class="tab-btn {{ $tab === 'historique' ? 'active' : '' }}">
            Historique
        </a>
    </div>
    
    @if($reservations->isEmpty())
        <div class="no-results">
            <i class="bi bi-info-circle"></i>
            <p>
                @if($tab === 'attente')
                    Aucune réservation en cours.
                @elseif($tab === 'empruntes')
                    Aucun livre emprunté.
                @else
                    Aucun historique disponible.
                @endif
            </p>
        </div>
    @else
        <div class="books-grid">
            @foreach($reservations as $reservation)
                <div class="book-card">
                    @php
                        $imagePath = 'images/books/' . $reservation->document->codeDoc . '.jpg';
                        $defaultImage = 'images/livreDefault.png';
                        $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                    @endphp
                    
                    <img src="{{ $imageUrl }}" 
                         class="book-image" 
                         alt="{{ $reservation->document->titre }}"
                         onerror="this.src='{{ asset($defaultImage) }}'">
                    
                    <div class="book-content">
                        <h3 class="book-title">{{ $reservation->document->titre }}</h3>
                        <p class="book-author">{{ $reservation->document->auteur }}</p>
                        
                        <div class="book-details">
                            <p class="reservation-date">
                                <i class="bi bi-calendar"></i>
                                @if($reservation->etat === 'reserve')
                                    Réservé le : {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}
                                @elseif($reservation->etat === 'emprunte')
                                    Emprunté le : {{ \Carbon\Carbon::parse($reservation->dateEmp)->format('d/m/Y') }}
                                @else
                                    {{ $reservation->etat === 'retourne' ? 'Retourné le' : 'Rejeté le' }} : {{ \Carbon\Carbon::parse($reservation->updated_at)->format('d/m/Y') }}
                                @endif
                            </p>
                            <span class="reservation-status 
                                @if($reservation->etat === 'reserve') status-reserved
                                @elseif($reservation->etat === 'emprunte') status-borrowed
                                @elseif($reservation->etat === 'retourne') status-returned
                                @else status-rejected @endif">
                                {{ ucfirst($reservation->etat) }}
                            </span>
                        </div>

                        @if($reservation->etat === 'reserve')
                            <form action="{{ route('user.reservations.cancel', $reservation->codeDoc) }}" method="POST" class="w-100">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-button danger w-100" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                    <i class="bi bi-x-circle"></i>
                                    Annuler la réservation
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-container">
            {{ $reservations->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection

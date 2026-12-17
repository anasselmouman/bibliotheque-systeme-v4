@extends('layouts.main')

@section('title', 'Domaines')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/user/domaines.css') }}">
@endsection

@section('content')
<div class="domaines-page">
    <div class="domaines-header">
        <h1 class="domaines-title">Domaines</h1>
        <p class="domaines-description">Sélectionnez un domaine pour voir les livres disponibles</p>
    </div>

    <div class="domaines-grid">
        @foreach($domaines as $domaine)
            <a href="{{ route('user.domaines.books', $domaine->id) }}" class="domaine-card">
                <div class="domaine-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h3 class="domaine-title">{{ $domaine->domaine }}</h3>
                <p class="domaine-count">
                    <i class="bi bi-book"></i>
                    {{ $domaine->documents()->count() }} livres
                </p>
            </a>
        @endforeach
    </div>
</div>
@endsection 
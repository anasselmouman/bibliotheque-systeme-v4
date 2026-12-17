@extends('layouts.modern')

@section('title', 'Modifier l\'utilisateur')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/modern-users.css') }}">
@endsection

@section('content')
<div class="edit-form">
    <div class="form-header">
        <h1>Modifier l'utilisateur</h1>
    </div>

    <form action="{{ route('utilisateurs.update', $utilisateur->codeUtil) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            {{-- Code (non modifiable) --}}
            <div class="form-group">
                <label>Code</label>
                <input type="text" class="form-control" value="{{ $utilisateur->codeUtil }}" disabled>
                <small class="text-muted">Ce champ n'est pas modifiable</small>
            </div>

            {{-- Nom --}}
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $utilisateur->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Prénom --}}
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                       value="{{ old('prenom', $utilisateur->prenom) }}" required>
                @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- CIN --}}
            <div class="form-group">
                <label>CIN</label>
                <input type="text" name="cin" class="form-control @error('cin') is-invalid @enderror"
                       value="{{ old('cin', $utilisateur->cin) }}" required>
                @error('cin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Téléphone --}}
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="tel" class="form-control @error('tel') is-invalid @enderror"
                    value="{{ old('tel', $utilisateur->tel) }}" required>
                @error('tel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Type --}}
            <div class="form-group">
                <label>Type</label>
                <div class="user-type-badge {{ $utilisateur->type }}">
                    <i class="bi {{ $utilisateur->type == 'admin' ? 'bi-shield-fill' : ($utilisateur->type == 'employe' ? 'bi-person-badge-fill' : 'bi-mortarboard-fill') }}"></i>
                    {{ ucfirst($utilisateur->type) }}
                </div>
            </div>
        </div>

        {{-- Employé --}}
        @if($utilisateur->type === 'employe' && $utilisateur->employe)
            <hr class="section-divider">
            <h2 class="section-title">Informations employé</h2>

            <div class="form-grid">
                <div class="form-group">
                    <label>DOTI</label>
                    <input type="text" name="doti" class="form-control @error('doti') is-invalid @enderror"
                           value="{{ old('doti', $utilisateur->employe->doti) }}" required>
                    @error('doti')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Département</label>
                    <select name="id_departement" class="form-control @error('id_departement') is-invalid @enderror" required>
                        @foreach($departements as $dep)
                            <option value="{{ $dep->id }}" 
                                {{ old('id_departement', $utilisateur->employe->id_departement) == $dep->id ? 'selected' : '' }}>
                                {{ $dep->departement }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_departement')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

        {{-- Étudiant --}}
        @elseif($utilisateur->type === 'etudiant' && $utilisateur->etudiant)
            <hr class="section-divider">
            <h2 class="section-title">Informations étudiant</h2>

            <div class="form-grid">
                <div class="form-group">
                    <label>Filière</label>
                    <select name="id_filier" class="form-control @error('id_filier') is-invalid @enderror" required>
                        @foreach($filiers as $fil)
                            <option value="{{ $fil->id }}"
                                {{ old('id_filier', $utilisateur->etudiant->id_filier) == $fil->id ? 'selected' : '' }}>
                                {{ $fil->filier }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_filier')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Statut</label>
                    <select name="active" class="form-control @error('active') is-invalid @enderror" required>
                        <option value="1" {{ old('active', $utilisateur->etudiant->active) == 1 ? 'selected' : '' }}>Actif</option>
                        <option value="0" {{ old('active', $utilisateur->etudiant->active) == 0 ? 'selected' : '' }}>Inactif</option>
                    </select>
                    @error('active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="form-actions">
            <button type="submit" class="action-btn action-btn-primary">
                <i class="bi bi-check-lg"></i>
                Mettre à jour
            </button>
            <a href="{{ route('utilisateurs.show', $utilisateur->codeUtil) }}" class="action-btn action-btn-secondary">
                <i class="bi bi-x-lg"></i>
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection

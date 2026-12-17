@extends('layouts.modern')

@section('title', 'Ajouter un étudiant')

@section('styles')
<style>
    .create-form {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .form-header {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-header h1 {
        font-size: 1.5rem;
        margin: 0;
        color: var(--text-color);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: var(--danger-color);
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1);
    }

    .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.75rem;
        color: var(--danger-color);
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border-color);
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .action-btn i {
        font-size: 1rem;
    }

    .action-btn-primary {
        background: var(--primary-color);
        color: white;
        border: none;
    }

    .action-btn-primary:hover {
        background: #4a45b3;
        color: white;
        transform: translateY(-1px);
    }

    .action-btn-secondary {
        background: #f8f9fa;
        color: var(--text-color);
        border: 1px solid var(--border-color);
    }

    .action-btn-secondary:hover {
        background: #e9ecef;
        color: var(--text-color);
        transform: translateY(-1px);
    }

    .action-btn:active {
        transform: translateY(0);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .status-badge.active {
        background: rgba(76, 175, 80, 0.1);
        color: var(--success-color);
    }

    .status-badge.inactive {
        background: rgba(244, 67, 54, 0.1);
        color: var(--danger-color);
    }
</style>
@endsection

@section('content')
<div class="create-form">
    <div class="form-header">
        <h1>Ajouter un étudiant</h1>
    </div>

    <form action="{{ route('etudiants.update', $etudiant->codeUtil) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            {{-- Filière --}}
            <div class="form-group">
                <label>Filière</label>
                <select name="id_filier" class="form-control @error('id_filier') is-invalid @enderror" required>
                    <option value="">-- Sélectionnez une filière --</option>
                    @foreach($filiers as $fil)
                        <option value="{{ $fil->id }}" 
                            {{ old('id_filier', $etudiant->id_filier) == $fil->id ? 'selected' : '' }}>
                            {{ $fil->filier }}
                        </option>
                    @endforeach
                </select>
                @error('id_filier')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Statut --}}
            <div class="form-group">
                <label>Statut</label>
                <select name="active" class="form-control @error('active') is-invalid @enderror" required>
                    <option value="1" {{ old('active', $etudiant->active) == 1 ? 'selected' : '' }}>
                        <span class="status-badge active">Actif</span>
                    </option>
                    <option value="0" {{ old('active', $etudiant->active) == 0 ? 'selected' : '' }}>
                        <span class="status-badge inactive">Inactif</span>
                    </option>
                </select>
                @error('active')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="action-btn action-btn-primary">
                <i class="bi bi-check-lg"></i>
                Enregistrer
            </button>
            <a href="{{ route('utilisateurs.show', $etudiant->codeUtil) }}" class="action-btn action-btn-secondary">
                <i class="bi bi-x-lg"></i>
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection

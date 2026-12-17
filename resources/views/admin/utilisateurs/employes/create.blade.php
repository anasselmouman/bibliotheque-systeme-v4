@extends('layouts.modern')

@section('title', 'Ajouter un employé')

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
</style>
@endsection

@section('content')
<div class="create-form">
    <div class="form-header">
        <h1>Ajouter un employé</h1>
    </div>

    <form action="{{ route('employes.update', $employe->codeUtil) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            {{-- DOTI --}}
            <div class="form-group">
                <label>DOTI</label>
                <input type="text" name="doti" class="form-control @error('doti') is-invalid @enderror"
                       value="{{ old('doti', $employe->doti) }}" required>
                @error('doti')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Département --}}
            <div class="form-group">
                <label>Département</label>
                <select name="id_departement" class="form-control @error('id_departement') is-invalid @enderror" required>
                    <option value="">-- Sélectionnez un département --</option>
                    @foreach($departements as $dep)
                        <option value="{{ $dep->id }}" 
                            {{ old('id_departement', $employe->id_departement) == $dep->id ? 'selected' : '' }}>
                            {{ $dep->departement }}
                        </option>
                    @endforeach
                </select>
                @error('id_departement')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="action-btn action-btn-primary">
                <i class="bi bi-check-lg"></i>
                Enregistrer
            </button>
            <a href="{{ route('utilisateurs.show', $employe->codeUtil) }}" class="action-btn action-btn-secondary">
                <i class="bi bi-x-lg"></i>
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection

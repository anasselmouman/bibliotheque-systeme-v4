@extends('layouts.modern')

@section('title', 'Edit Document')

@section('styles')
<link href="{{ asset('css/admin/document-edit.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="edit-header">
    <h1>Modifier le document</h1>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('documents.update', $document->codeDoc) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="codeDoc" class="form-label">Code du document</label>
                <input type="text" 
                       name="codeDoc" 
                       id="codeDoc" 
                       class="form-input form-input-readonly" 
                       value="{{ $document->codeDoc }}" 
                       readonly>
            </div>

            <input type="hidden" name="id_domaine" value="{{ $document->domaine->id }}">

            <div class="form-group">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" 
                       name="titre" 
                       id="titre" 
                       class="form-input @error('titre') form-input-error @enderror" 
                       value="{{ old('titre', $document->titre) }}" 
                       required>
                @error('titre')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Type</label>
                @php $types = ['livre', 'rapport', 'fascicule', 'autre']; @endphp
                <select name="type" 
                        id="type" 
                        class="form-select @error('type') form-select-error @enderror" 
                        required>
                    <option value="">-- Choisissez --</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ old('type', $document->type) == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="id_theme" class="form-label">Thème</label>
                <select name="id_theme" 
                        id="id_theme" 
                        class="form-select @error('id_theme') form-select-error @enderror">
                    <option value="">-- Sélectionnez un thème --</option>
                    @foreach($themes as $theme)
                        <option value="{{ $theme->id }}" {{ old('id_theme', $document->id_theme) == $theme->id ? 'selected' : '' }}>
                            {{ $theme->theme }}
                        </option>
                    @endforeach
                </select>
                @error('id_theme')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="auteur" class="form-label">Auteur</label>
                <input type="text" 
                       name="auteur" 
                       id="auteur" 
                       class="form-input @error('auteur') form-input-error @enderror" 
                       value="{{ old('auteur', $document->auteur) }}">
                @error('auteur')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="editeur" class="form-label">Éditeur</label>
                <textarea name="editeur" 
                       id="editeur" 
                       class="form-input @error('editeur') form-input-error @enderror" 
                       rows="3">{{ old('editeur', $document->editeur) }}</textarea>
                @error('editeur')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="collection" class="form-label">Collection</label>
                <textarea name="collection" 
                       id="collection" 
                       class="form-input @error('collection') form-input-error @enderror" 
                       rows="3">{{ old('collection', $document->collection) }}</textarea>
                @error('collection')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ url()->previous() }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
            <button type="submit" class="submit-btn">
                <i class="bi bi-check-circle"></i>
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection

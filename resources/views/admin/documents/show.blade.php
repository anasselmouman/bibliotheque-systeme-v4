@extends('layouts.modern')

@section('title', 'Document Details')

@section('styles')
<link href="{{ asset('css/admin/documents-show.css') }}" rel="stylesheet">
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

<div class="document-container">
    <div class="document-image">
        <form action="{{ route('documents.updateImage', $document->codeDoc) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="image-upload-form">
            @csrf
            @method('PUT')
            <input type="file" 
                   name="image" 
                   id="imageInput" 
                   accept="image/*" 
                   class="image-input" 
                   onchange="this.form.submit()">
            <label for="imageInput" class="image-label">
                @php
                    $imagePath = 'images/books/' . $document->codeDoc . '.jpg';
                    $hasImage = file_exists(public_path($imagePath));
                @endphp
                @if($hasImage)
                    <img src="{{ asset($imagePath) }}" alt="{{ $document->titre }}" class="book-cover">
                @else
                    <div class="no-image">
                        <i class="bi bi-image"></i>
                        <span>Ajouter une image</span>
                    </div>
                @endif
            </label>
        </form>
        <a href="{{ route('reservations.index', ['codeDoc' => $document->codeDoc]) }}" 
           class="action-btn action-btn-info mt-3">
            <i class="bi bi-book"></i>
            Voir les réservations
        </a>
    </div>

    <div class="document-content">
        <div class="document-header">
            <h1>{{ $document->titre }}</h1>
            <div class="action-buttons">
                <a href="{{ route('documents.edit', ['codeDoc' => $document->codeDoc, 'domain' => $document->id_domaine]) }}" 
                   class="action-btn action-btn-warning">
                    <i class="bi bi-pencil"></i>
                    Modifier
                </a>
                <form action="{{ route('documents.destroy', $document->codeDoc) }}" 
                      method="POST" 
                      style="display:inline-block;" 
                      onsubmit="return confirm('Supprimer ce document ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-btn action-btn-danger">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <div class="info-card">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Code</span>
                    <span class="info-value">{{ $document->codeDoc }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Type</span>
                    <span class="info-value">{{ $document->type }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Auteur</span>
                    <span class="info-value">{{ $document->auteur }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Éditeur</span>
                    <span class="info-value info-value-multiline">{{ $document->editeur }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Collection</span>
                    <span class="info-value info-value-multiline">{{ $document->collection }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Domaine</span>
                    <span class="info-value">{{ $document->domaine->domaine ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Thème</span>
                    <span class="info-value">{{ $document->theme->theme ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="document-bottom-section">
    <h3 class="section-header">Exemplaires associés</h3>

    @if($document->exemplaires->isEmpty())
        <p>Aucun exemplaire trouvé.</p>
    @else
        <div class="exemplaires-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Numéro d'inventaire</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($document->exemplaires as $ex)
                        <tr>
                            <td>{{ $ex->inv }}</td>
                            <td>
                                @if($ex->disponible)
                                    <span class="status-badge status-badge-success">Disponible</span>
                                @else
                                    <span class="status-badge status-badge-danger">Indisponible</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('exemplaires.destroy', $ex->inv) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Supprimer cet exemplaire ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-btn-danger">
                                        <i class="bi bi-trash"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="add-exemplaire-form">
        <h4 class="section-header">Ajouter un exemplaire</h4>
        <form method="POST" action="{{ route('exemplaires.store', $document->codeDoc) }}" class="form-grid">
            @csrf
            <div class="form-group">
                <label for="inv" class="form-label">Numéro d'inventaire</label>
                <input type="number" 
                       name="inv" 
                       id="inv" 
                       class="form-input @error('inv') form-input-error @enderror" 
                       required>
                @error('inv')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="submit-btn">Ajouter</button>
        </form>
    </div>
</div>

<a href="{{ route('documents.index') }}" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    Retour
</a>
@endsection

@section('scripts')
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

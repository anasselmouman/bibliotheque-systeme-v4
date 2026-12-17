@extends('layouts.modern')

@section('title', 'Documents du domaine')

@section('styles')
<link href="{{ asset('css/admin/domain-documents.css') }}" rel="stylesheet">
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

<div class="domain-header">
    <h1 class="domain-title">Domaine : {{ $domaine->domaine }}</h1>
    <a href="{{ route('documents.create', $domaine->id) }}" class="add-doc-btn">
        <i class="bi bi-plus-circle"></i>
        Ajouter un document
    </a>
</div>

<div class="filters-container">
    <form method="GET" action="{{ route('domaine.index', $domaine->id) }}" class="search-form">
        <input type="text" 
               name="search" 
               class="search-input"
               placeholder="Rechercher par titre ou code"
               value="{{ request('search') }}">
        <button type="submit" class="search-button">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <form method="GET" action="{{ route('domaine.index', $domaine->id) }}">
        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
        @if(request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
        <select name="theme_id" 
                class="filter-select" 
                onchange="this.form.submit()">
            <option value="">Tous les thèmes</option>
            @foreach($domaine->themes as $theme)
                <option value="{{ $theme->id }}" {{ request('theme_id') == $theme->id ? 'selected' : '' }}>
                    {{ $theme->theme }}
                </option>
            @endforeach
        </select>
    </form>

    <form method="GET" action="{{ route('domaine.index', $domaine->id) }}">
        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
        @if(request('theme_id')) <input type="hidden" name="theme_id" value="{{ request('theme_id') }}"> @endif
        <select name="type" 
                class="filter-select" 
                onchange="this.form.submit()">
            <option value="">Tous les types</option>
            @php $types = ['livre', 'rapport', 'fascicule', 'autre']; @endphp
            @foreach($types as $type)
                <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
    </form>
</div>

@if($documents->isEmpty())
    <div class="empty-state">
        <i class="bi bi-search empty-state-icon"></i>
        <p class="empty-state-text">Aucun document trouvé pour ce domaine.</p>
    </div>
@else
    <div class="documents-table">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Titre</th>
                    <th>Thème</th>
                    <th>Auteur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($documents as $doc)
                    <tr onclick="window.location='/admin/documents/{{ $doc->codeDoc }}'">
                        <td class="document-code">{{ $doc->codeDoc }}</td>
                        <td class="document-title">
                            @php
                                $imagePath = 'images/books/' . $doc->codeDoc . '.jpg';
                                $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
                            @endphp
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" alt="Couverture de {{ $doc->titre }}" class="book-thumbnail">
                            @endif
                            <span class="book-title">{{ $doc->titre }}</span>
                        </td>
                        <td>{{ $doc->theme->theme ?? '-' }}</td>
                        <td>{{ $doc->auteur }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="pagination-container">
    {{ $documents->appends(request()->except('page'))->links() }}
</div>

<div class="mt-4">
    <a href="{{ route('documents.index') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Retour aux domaines
    </a>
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

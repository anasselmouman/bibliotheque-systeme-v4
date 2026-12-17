@extends('layouts.modern')

@section('title', 'Documents')

@section('styles')
<link href="{{ asset('css/admin/documents-index.css') }}" rel="stylesheet">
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

<div class="domaines-container">
        <h2 class="mb-3">Domaines disponibles</h2>
        <div class="domaines-scroll">
            @foreach($domaines as $domaine)
                <a href="{{ route('domaine.index', $domaine->id) }}" 
                   class="domaine-btn {{ request()->route('id') == $domaine->id ? 'active' : '' }}">
                    {{ $domaine->domaine }}
                </a>
            @endforeach
        </div>
    </div>

<div class="page-header">
    <h1>Documents</h1>
    <a href="{{ route('documents.select') }}" class="action-btn action-btn-primary">
        <i class="bi bi-plus-circle"></i>
        Ajouter un document
    </a>
</div>

<div class="search-container">
    <form method="GET" action="{{ route('documents.index') }}" class="search-form">
        <input type="text" 
               name="search" 
               class="search-input" 
               placeholder="Rechercher par titre ou code"
               value="{{ request('search') }}">
        <button type="submit" class="search-btn">
            <i class="bi bi-search"></i>
            Rechercher
        </button>
    </form>
</div>

<div class="documents-table">
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Titre</th>
                <th>Domaine</th>
                <th>Auteur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($documents as $Doc)
            <tr onclick="window.location='/admin/documents/{{ $Doc->codeDoc }}'">
                <td>{{ $Doc->codeDoc }}</td>
                <td class="title-cell">
                    @php
                        $imagePath = 'images/books/' . $Doc->codeDoc . '.jpg';
                        $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
                    @endphp
                    @if($imageUrl)
                        <img src="{{ $imageUrl }}" alt="Couverture de {{ $Doc->titre }}" class="book-thumbnail">
                    @endif
                    <span class="book-title">{{ $Doc->titre }}</span>
                </td>
                <td>{{ $Doc->domaine->domaine }}</td>
                <td>{{ $Doc->auteur }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $documents->appends(request()->except('page'))->links() }}
</div>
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
                }, 4000);
            }, 4000);
        });
    });
</script>
@endsection

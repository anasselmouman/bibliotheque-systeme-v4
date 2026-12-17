@extends('layouts.modern')

@section('title', 'Select Domain')

@section('styles')
<link href="{{ asset('css/admin/documents-select.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="select-header">
    <h1>Choisissez un domaine pour ajouter un document</h1>
</div>

<div class="domaines-grid">
    @foreach($domaines as $domaine)
        <a href="{{ route('documents.create', $domaine->id) }}" class="domaine-card">
            <div class="domaine-icon">
                <i class="bi bi-folder"></i>
            </div>
            <div class="domaine-content">
                <h3 class="domaine-title">{{ $domaine->domaine }}</h3>
                <p class="domaine-description">Ajouter un nouveau document dans ce domaine</p>
            </div>
        </a>
    @endforeach
</div>

<a href="{{ route('documents.index') }}" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    Retour
</a>
@endsection

@extends('layouts.modern')

@section('title', 'Utilisateurs')

@section('page-title', 'Gestion des utilisateurs')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/modern-users.css') }}">
@endsection

@section('content')

    <div class="page-actions">
        <h2>Liste des utilisateurs</h2>
        <a href="{{ route('utilisateurs.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i>
            <span>Ajouter un utilisateur</span>
        </a>
    </div>

    <div class="search-filters">
        <div class="search-container">
            <form method="GET" action="{{ route('utilisateurs.index') }}" class="search-form" id="search-form">
                <input type="text" 
                       name="cin" 
                       class="search-input"
                       placeholder="Rechercher"
                       value="{{ request('cin') }}">
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <div class="filter-box">
            <select class="filter-select" id="typeFilter">
                <option value="">Tous les types</option>
                <option value="admin" {{ request('type') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                <option value="employe" {{ request('type') == 'employe' ? 'selected' : '' }}>Employés</option>
                <option value="etudiant" {{ request('type') == 'etudiant' ? 'selected' : '' }}>Étudiants</option>
            </select>
        </div>
    </div>

    <form id="search-form" method="GET" action="{{ route('utilisateurs.index') }}" class="d-none"></form>

    <table class="users-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Code</th>
                <th>Type</th>
            </tr>
        </thead>

        <tbody>
        @if(count($utilisateurs))
            @foreach($utilisateurs as $utilisateur)
                <tr onclick="window.location.href='{{ route('utilisateurs.show', $utilisateur->codeUtil) }}'">
                    <td>{{ $utilisateur->nom }}</td>
                    <td>{{ $utilisateur->prenom }}</td>
                    <td>{{ $utilisateur->codeUtil }}</td>
                    <td>
                        <span class="user-badge {{ $utilisateur->type }}">
                            @if($utilisateur->type == 'admin')
                                <i class="bi bi-shield-fill"></i>
                            @elseif($utilisateur->type == 'employe')
                                <i class="bi bi-person-badge-fill"></i>
                            @else
                                <i class="bi bi-mortarboard-fill"></i>
                            @endif
                            {{ ucfirst($utilisateur->type) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>Aucun utilisateur trouvé</p>
                    </div>
                </td>
            </tr>
        @endif
        </tbody>
    </table>

    <div class="pagination-container">
        {{ $utilisateurs->appends(request()->except('page'))->links() }}
    </div>

@endsection

@section('scripts')
<script>
    // Handle type filter
    document.getElementById('typeFilter').addEventListener('change', function() {
        const type = this.value;
        const params = new URLSearchParams(window.location.search);

        if (type) {
            params.set('type', type);
        } else {
            params.delete('type');
        }
        
        window.location.search = params.toString();
    });

    // Handle alert messages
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

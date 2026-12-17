@extends('layouts.modern')

@section('title', 'Nouvel utilisateur')

@section('page-title', 'Ajouter un utilisateur')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/modern-forms.css') }}">
@endsection

@section('content')
    <div class="form-container">
        <form id="formUtil" action="{{ route('utilisateurs.store') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                {{-- Code Utilisateur --}}
                <div class="form-group">
                    <label class="form-label" for="codeUtil">Code utilisateur</label>
                    <input type="text" 
                           id="codeUtil"
                           name="codeUtil" 
                           class="form-control @error('codeUtil') is-invalid @enderror"
                           value="{{ old('codeUtil') }}" 
                           required>
                    @error('codeUtil')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- CIN --}}
                <div class="form-group">
                    <label class="form-label" for="cin">CIN</label>
                    <input type="text" 
                           id="cin"
                           name="cin" 
                           class="form-control @error('cin') is-invalid @enderror"
                           value="{{ old('cin') }}" 
                           required>
                    @error('cin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nom --}}
                <div class="form-group">
                    <label class="form-label" for="nom">Nom</label>
                    <input type="text" 
                           id="nom"
                           name="nom" 
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom') }}" 
                           required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Prénom --}}
                <div class="form-group">
                    <label class="form-label" for="prenom">Prénom</label>
                    <input type="text" 
                           id="prenom"
                           name="prenom" 
                           class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom') }}" 
                           required>
                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Téléphone --}}
                <div class="form-group">
                    <label class="form-label" for="tel">Téléphone</label>
                    <input type="tel" 
                           id="tel"
                           name="tel" 
                           class="form-control @error('tel') is-invalid @enderror"
                           value="{{ old('tel') }}" 
                           required>
                    @error('tel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="form-group">
                    <label class="form-label" for="pass">Mot de passe</label>
                    <input type="password" 
                           id="pass"
                           name="pass" 
                           class="form-control @error('pass') is-invalid @enderror"
                           required>
                    @error('pass')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="password-strength">
                        <div class="strength-meter">
                            <div></div>
                        </div>
                        <div class="strength-text"></div>
                    </div>
                </div>
            </div>

            {{-- Type Selection --}}
            <div class="form-group">
                <label class="form-label">Type d'utilisateur</label>
                <div class="type-selection">
                    <div class="type-option employe">
                        <input type="radio" 
                               id="type_employe" 
                               name="type" 
                               value="employe" 
                               {{ old('type') == 'employe' ? 'checked' : '' }}>
                        <label for="type_employe">
                            <span class="type-icon">
                                <i class="bi bi-person-badge-fill"></i>
                            </span>
                            <span>Employé</span>
                        </label>
                    </div>

                    <div class="type-option etudiant">
                        <input type="radio" 
                               id="type_etudiant" 
                               name="type" 
                               value="etudiant"
                               {{ old('type') == 'etudiant' ? 'checked' : '' }}>
                        <label for="type_etudiant">
                            <span class="type-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </span>
                            <span>Étudiant</span>
                        </label>
                    </div>

                    <div class="type-option admin">
                        <input type="radio" 
                               id="type_admin" 
                               name="type" 
                               value="admin"
                               {{ old('type') == 'admin' ? 'checked' : '' }}>
                        <label for="type_admin">
                            <span class="type-icon">
                                <i class="bi bi-shield-fill"></i>
                            </span>
                            <span>Administrateur</span>
                        </label>
                    </div>
                </div>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('utilisateurs.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i>
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Créer l'utilisateur
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    // Password strength checker
    const passwordInput = document.getElementById('pass');
    const strengthMeter = document.querySelector('.strength-meter div');
    const strengthText = document.querySelector('.strength-text');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        let message = '';

        // Length check
        if (password.length >= 8) strength += 1;
        
        // Contains number
        if (/\d/.test(password)) strength += 1;
        
        // Contains letter
        if (/[a-zA-Z]/.test(password)) strength += 1;
        
        // Contains special character
        if (/[^A-Za-z0-9]/.test(password)) strength += 1;

        // Update UI
        if (password.length === 0) {
            strengthMeter.style.width = '0';
            strengthMeter.style.background = '#eee';
            strengthText.textContent = '';
        } else if (strength <= 2) {
            strengthMeter.style.width = '33.33%';
            strengthMeter.style.background = 'var(--danger-color)';
            strengthText.textContent = 'Faible';
            strengthText.style.color = 'var(--danger-color)';
        } else if (strength === 3) {
            strengthMeter.style.width = '66.66%';
            strengthMeter.style.background = 'var(--warning-color)';
            strengthText.textContent = 'Moyen';
            strengthText.style.color = 'var(--warning-color)';
        } else {
            strengthMeter.style.width = '100%';
            strengthMeter.style.background = 'var(--success-color)';
            strengthText.textContent = 'Fort';
            strengthText.style.color = 'var(--success-color)';
        }
    });
</script>
@endsection

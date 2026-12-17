<?php $__env->startSection('title', 'Nouvel utilisateur'); ?>

<?php $__env->startSection('page-title', 'Ajouter un utilisateur'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/modern-forms.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="form-container">
        <form id="formUtil" action="<?php echo e(route('utilisateurs.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="form-grid">
                
                <div class="form-group">
                    <label class="form-label" for="codeUtil">Code utilisateur</label>
                    <input type="text" 
                           id="codeUtil"
                           name="codeUtil" 
                           class="form-control <?php $__errorArgs = ['codeUtil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('codeUtil')); ?>" 
                           required>
                    <?php $__errorArgs = ['codeUtil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label" for="cin">CIN</label>
                    <input type="text" 
                           id="cin"
                           name="cin" 
                           class="form-control <?php $__errorArgs = ['cin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('cin')); ?>" 
                           required>
                    <?php $__errorArgs = ['cin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label" for="nom">Nom</label>
                    <input type="text" 
                           id="nom"
                           name="nom" 
                           class="form-control <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('nom')); ?>" 
                           required>
                    <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label" for="prenom">Prénom</label>
                    <input type="text" 
                           id="prenom"
                           name="prenom" 
                           class="form-control <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('prenom')); ?>" 
                           required>
                    <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label" for="tel">Téléphone</label>
                    <input type="tel" 
                           id="tel"
                           name="tel" 
                           class="form-control <?php $__errorArgs = ['tel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('tel')); ?>" 
                           required>
                    <?php $__errorArgs = ['tel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label" for="pass">Mot de passe</label>
                    <input type="password" 
                           id="pass"
                           name="pass" 
                           class="form-control <?php $__errorArgs = ['pass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           required>
                    <?php $__errorArgs = ['pass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="password-strength">
                        <div class="strength-meter">
                            <div></div>
                        </div>
                        <div class="strength-text"></div>
                    </div>
                </div>
            </div>

            
            <div class="form-group">
                <label class="form-label">Type d'utilisateur</label>
                <div class="type-selection">
                    <div class="type-option employe">
                        <input type="radio" 
                               id="type_employe" 
                               name="type" 
                               value="employe" 
                               <?php echo e(old('type') == 'employe' ? 'checked' : ''); ?>>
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
                               <?php echo e(old('type') == 'etudiant' ? 'checked' : ''); ?>>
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
                               <?php echo e(old('type') == 'admin' ? 'checked' : ''); ?>>
                        <label for="type_admin">
                            <span class="type-icon">
                                <i class="bi bi-shield-fill"></i>
                            </span>
                            <span>Administrateur</span>
                        </label>
                    </div>
                </div>
                <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('utilisateurs.index')); ?>" class="btn btn-secondary">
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/utilisateurs/create.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | ENS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/modern-login.css')); ?>">
</head>
<body>
    <div class="page-header">
        <h1>Bibliothèque ENS</h1>
        <p>Accédez à vos ressources documentaires 📚</p>
    </div>

    <div class="login-container">
        <div class="form-title">Connexion</div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('tologin')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="codeUtil">Code Utilisateur</label>
                <input type="text" 
                       class="form-control" 
                       id="codeUtil"  
                       name="codeUtil" 
                       placeholder="Entrez votre MASAR ou CIN" 
                       required
                       autocomplete="username">
            </div>

            <div class="form-group">
                <label for="pass">Mot de passe</label>
                <input type="password" 
                       class="form-control" 
                       id="pass" 
                       name="pass" 
                       placeholder="Entrez votre mot de passe" 
                       required
                       autocomplete="current-password">
            </div>

            <div class="form-group remember-me">
                <label class="checkbox-container">
                    <input type="checkbox" name="remember" id="remember">
                    <span class="checkmark"></span>
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="btn-ens">Se connecter</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/auth/login.blade.php ENDPATH**/ ?>
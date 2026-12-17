<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin | ENS</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.css')); ?>">


</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-ens pl-2 pr-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('admin.dashboard')); ?>">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="ENS Logo" class="logo-ens">
                ENS  <span class=" ml-4 badge badge-primary">Admin</span>
            </a>
            <button class="navbar-toggler text-white" type="button" data-toggle="collapse" data-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation"> ☰ </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('utilisateurs.index')); ?>">Utilisateurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('documents.index')); ?>">Documents</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('reservations.index')); ?>">Réservations</a></li>
                    <li class="nav-item">
                        <li class="nav-item">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="logout-button ml-3" type="submit">Déconnexion</button>
                            </form>
                        </li>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const logoutForm = document.querySelector("form[action='<?php echo e(route('logout')); ?>']");
            if (logoutForm) {
                logoutForm.addEventListener("submit", function(e) {
                    const confirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
                    if (!confirmed) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>

</body>
</html>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
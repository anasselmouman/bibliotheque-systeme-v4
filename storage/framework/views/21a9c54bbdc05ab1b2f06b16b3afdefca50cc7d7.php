<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque - Espace Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Bibliothèque</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="<?php echo e(route('user.books.index')); ?>">Livres</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.selectDm')); ?>">Domaines</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.reservations')); ?>">Réservations</a>
                </li>
            </ul>
            <div class="ml-3 d-flex align-items-center">
                <span class="mr-3">
                    <?php echo e(Auth::user()->prenom); ?> <?php echo e(Auth::user()->nom); ?>

                    (<?php echo e(ucfirst(Auth::user()->type)); ?>)
                </span>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="mb-0">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?')">
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar : Domaines -->
            <aside class="col-md-3">
                <div class="sidebar p-3 bg-white rounded shadow-sm">
                    <h5>Domaines</h5>
                    <ul class="list-group">
                        <?php $__currentLoopData = $domaines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domaine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="list-group-item">
                                <a href="" class="text-dark"><?php echo e($domaine->domaine); ?></a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="col-md-9">
                <!-- Section livres -->
                <section class="books-section mb-5">
                    <?php echo $__env->yieldContent('books-content'); ?>
                </section>

                <!-- Section réservations -->
                <section class="reservations-section">
                    <?php echo $__env->yieldContent('reservations-content'); ?>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/layouts/user.blade.php ENDPATH**/ ?>
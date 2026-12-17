<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | ENS Bibliothèque</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/user/main-layout.css')); ?>">
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <div class="app-container">
        <!-- Success Message -->

        <!-- Navigation -->
        <nav class="top-nav">
            <div class="nav-container">
                <div class="nav-left">
                    <button class="mobile-menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <a href="<?php echo e(route('user.books.index')); ?>" class="brand">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="ENS Logo" class="logo-img">
                        <span class="brand-text">ENS Bibliothèque</span>
                    </a>
                </div>
                
                <div class="nav-center">
                    <div class="search-container">
                        <form action="<?php echo e(route('user.books.search')); ?>" method="GET" class="search-form">
                            <input type="text" name="query" placeholder="Rechercher un livre..." class="search-input">
                            <button type="submit" class="search-button">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="nav-right">
                    <div class="user-info">
                        <span class="user-name"><?php echo e(Auth::user()->prenom); ?> <?php echo e(Auth::user()->nom); ?></span>
                        <span class="separator">|</span>
                        <span class="user-role"><?php echo e(ucfirst(Auth::user()->type)); ?></span>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="logout-button">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="bottom-nav">
                <a href="<?php echo e(route('user.books.index')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('user.books.*') ? 'active' : ''); ?>">
                    <i class="bi bi-book"></i>
                    <span>Livres</span>
                </a>
                <a href="<?php echo e(route('user.domaines')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('user.domaines') || request()->routeIs('user.domaines.books') ? 'active' : ''); ?>">
                    <i class="bi bi-grid"></i>
                    <span>Domaines</span>
                </a>
                <a href="<?php echo e(route('user.reservations')); ?>" class="bottom-nav-item <?php echo e(request()->routeIs('user.reservations') ? 'active' : ''); ?>">
                    <i class="bi bi-bookmark"></i>
                    <span>Réservations</span>
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-wrapper">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <?php echo $__env->yieldContent('scripts'); ?>
    <script>
        // Auto-hide success message after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('successMessage');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 500);
                }, 3500);
            }
        });
    </script>
</body>
</html> <?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/layouts/main.blade.php ENDPATH**/ ?>
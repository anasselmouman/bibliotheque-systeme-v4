<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | ENS</title>
    
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin/modern-layout.css')); ?>">
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="ENS Logo" class="logo-img">
                    <span class="logo-text">ENS</span>
                    <span class="admin-badge">Admin</span>
                </div>
            </div>

            <nav class="nav-menu">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="<?php echo e(route('utilisateurs.index')); ?>" class="nav-item <?php echo e(request()->routeIs('utilisateurs.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Utilisateurs</span>
                </a>
                <a href="<?php echo e(route('documents.index')); ?>" class="nav-item <?php echo e(request()->routeIs('documents.*') ? 'active' : ''); ?>">
                    <i class="bi bi-book-fill"></i>
                    <span>Documents</span>
                </a>
                <a href="<?php echo e(route('reservations.index')); ?>" class="nav-item <?php echo e(request()->routeIs('reservations.*') ? 'active' : ''); ?>">
                    <i class="bi bi-bookmark-fill"></i>
                    <span>Réservations</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <button class="mobile-menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <h1 class="page-title"><?php echo $__env->yieldContent('page-title'); ?></h1>

                <div class="user-menu">
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-flex align-items-center">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="logout-button">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </header>

            <div class="content-wrapper">

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            const body = document.body;
            
            menuToggle?.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                body.classList.toggle('sidebar-active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 768 && 
                    sidebar.classList.contains('active') && 
                    !sidebar.contains(e.target) && 
                    !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                    body.classList.remove('sidebar-active');
                }
            });

            // Logout confirmation
            const logoutForm = document.querySelector("form[action='<?php echo e(route('logout')); ?>']");
            logoutForm?.addEventListener("submit", function(e) {
                const confirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
                if (!confirmed) {
                    e.preventDefault();
                }
            });
        });
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html> <?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/layouts/modern.blade.php ENDPATH**/ ?>
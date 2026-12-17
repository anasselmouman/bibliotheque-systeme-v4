<?php $__env->startSection('title', 'Tableau de bord'); ?>

<?php $__env->startSection('page-title', 'Tableau de bord'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/modern-dashboard.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="<?php echo e(route('utilisateurs.create')); ?>" class="quick-action">
            <i class="bi bi-person-plus-fill"></i>
            <span class="quick-action-text">Nouvel utilisateur</span>
        </a>
        <a href="<?php echo e(route('documents.index')); ?>" class="quick-action">
            <i class="bi bi-file-earmark-plus-fill"></i>
            <span class="quick-action-text">Gérer les documents</span>
        </a>
        <a href="<?php echo e(route('reservations.index')); ?>" class="quick-action">
            <i class="bi bi-bookmark-plus-fill"></i>
            <span class="quick-action-text">Gérer les réservations</span>
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="dashboard-stats">
        <a href="<?php echo e(route('reservations.index')); ?>" class="stat-card reservations">
            <div class="stat-icon">
                <i class="bi bi-bookmark-fill"></i>
            </div>
            <div class="stat-title">Réservations actives</div>
            <div class="stat-value"><?php echo e($reservationsCount); ?></div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up-right"></i>
                <span>12% ce mois</span>
            </div>
        </a>

        <a href="<?php echo e(route('documents.index')); ?>" class="stat-card documents">
            <div class="stat-icon">
                <i class="bi bi-book-fill"></i>
            </div>
            <div class="stat-title">Documents disponibles</div>
            <div class="stat-value"><?php echo e($docsCount); ?></div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up-right"></i>
                <span>8 nouveaux</span>
            </div>
        </a>

        <a href="<?php echo e(route('utilisateurs.index')); ?>?type=etudiant" class="stat-card students">
            <div class="stat-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="stat-title">Étudiants inscrits</div>
            <div class="stat-value"><?php echo e($etudiantsCount); ?></div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up-right"></i>
                <span>5 nouveaux</span>
            </div>
        </a>

        <a href="<?php echo e(route('utilisateurs.index')); ?>?type=employe" class="stat-card employees">
            <div class="stat-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <div class="stat-title">Employés actifs</div>
            <div class="stat-value"><?php echo e($employesCount); ?></div>
            <div class="stat-change">
                <span>Total</span>
            </div>
        </a>
    </div>

    <!-- Recent Activity -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">Activité récente</h2>
        </div>

        <div class="activity-list">
            <?php if(isset($recentReservations) && count($recentReservations)): ?>
                <?php $__currentLoopData = $recentReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-bookmark-fill"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">
                                <?php echo e($reservation->user->nom); ?> <?php echo e($reservation->user->prenom); ?> a réservé "<?php echo e($reservation->document->titre); ?>"
                            </div>
                            <div class="activity-meta">
                                <div class="activity-time">
                                    <i class="bi bi-clock"></i>
                                    <span><?php echo e($reservation->created_at->diffForHumans()); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Aucune activité récente</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
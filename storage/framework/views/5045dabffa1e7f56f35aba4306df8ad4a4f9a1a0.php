<?php $__env->startSection('title', 'Mes Réservations'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/user/reservations.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="books-page">
    <?php if(session('success')): ?>
        <div class="success-message" id="successMessage">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="books-header">
        <h1 class="books-title">Mes réservations</h1>
    </div>

    <div class="tabs">
        <a href="<?php echo e(route('user.reservations', array_merge(request()->query(), ['tab' => 'attente']))); ?>"
           class="tab-btn <?php echo e($tab === 'attente' ? 'active' : ''); ?>">
            En attente
        </a>

        <a href="<?php echo e(route('user.reservations', array_merge(request()->query(), ['tab' => 'empruntes']))); ?>"
           class="tab-btn <?php echo e($tab === 'empruntes' ? 'active' : ''); ?>">
            Empruntés
        </a>

        <a href="<?php echo e(route('user.reservations', array_merge(request()->query(), ['tab' => 'historique']))); ?>"
           class="tab-btn <?php echo e($tab === 'historique' ? 'active' : ''); ?>">
            Historique
        </a>
    </div>
    
    <?php if($reservations->isEmpty()): ?>
        <div class="no-results">
            <i class="bi bi-info-circle"></i>
            <p>
                <?php if($tab === 'attente'): ?>
                    Aucune réservation en cours.
                <?php elseif($tab === 'empruntes'): ?>
                    Aucun livre emprunté.
                <?php else: ?>
                    Aucun historique disponible.
                <?php endif; ?>
            </p>
        </div>
    <?php else: ?>
        <div class="books-grid">
            <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="book-card">
                    <?php
                        $imagePath = 'images/books/' . $reservation->document->codeDoc . '.jpg';
                        $defaultImage = 'images/livreDefault.png';
                        $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                    ?>
                    
                    <img src="<?php echo e($imageUrl); ?>" 
                         class="book-image" 
                         alt="<?php echo e($reservation->document->titre); ?>"
                         onerror="this.src='<?php echo e(asset($defaultImage)); ?>'">
                    
                    <div class="book-content">
                        <h3 class="book-title"><?php echo e($reservation->document->titre); ?></h3>
                        <p class="book-author"><?php echo e($reservation->document->auteur); ?></p>
                        
                        <div class="book-details">
                            <p class="reservation-date">
                                <i class="bi bi-calendar"></i>
                                <?php if($reservation->etat === 'reserve'): ?>
                                    Réservé le : <?php echo e(\Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y')); ?>

                                <?php elseif($reservation->etat === 'emprunte'): ?>
                                    Emprunté le : <?php echo e(\Carbon\Carbon::parse($reservation->dateEmp)->format('d/m/Y')); ?>

                                <?php else: ?>
                                    <?php echo e($reservation->etat === 'retourne' ? 'Retourné le' : 'Rejeté le'); ?> : <?php echo e(\Carbon\Carbon::parse($reservation->updated_at)->format('d/m/Y')); ?>

                                <?php endif; ?>
                            </p>
                            <span class="reservation-status 
                                <?php if($reservation->etat === 'reserve'): ?> status-reserved
                                <?php elseif($reservation->etat === 'emprunte'): ?> status-borrowed
                                <?php elseif($reservation->etat === 'retourne'): ?> status-returned
                                <?php else: ?> status-rejected <?php endif; ?>">
                                <?php echo e(ucfirst($reservation->etat)); ?>

                            </span>
                        </div>

                        <?php if($reservation->etat === 'reserve'): ?>
                            <form action="<?php echo e(route('user.reservations.cancel', $reservation->codeDoc)); ?>" method="POST" class="w-100">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="action-button danger w-100" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                    <i class="bi bi-x-circle"></i>
                                    Annuler la réservation
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="pagination-container">
            <?php echo e($reservations->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/users/reservations/index.blade.php ENDPATH**/ ?>
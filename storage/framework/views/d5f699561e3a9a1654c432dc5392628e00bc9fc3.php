<?php $__env->startSection('title', 'Gestion des Réservations'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/admin/reservations/index.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/admin/reservations/attente.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/admin/reservations/empruntes.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/admin/reservations/historique.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div id="alert-success" class="alert-success">
        <?php echo e(session('success')); ?>

    </div>

    <script>
        setTimeout(function() {
            let alert = document.getElementById('alert-success');
            if (alert) {
                alert.style.animation = 'slideOut 0.3s ease-in forwards';
                setTimeout(() => alert.remove(), 300);
            }
        }, 3000);
    </script>
<?php endif; ?>

<div class="page-header">
    <h1 class="page-title">Gestion des Réservations</h1>
</div>

<div class="filters-card">
    <form method="GET" action="<?php echo e(route('reservations.index')); ?>">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>">

        <div class="filters-header">
            <h2 class="section-title">Filtres de recherche</h2>
            <button type="button" class="date-filter-btn" onclick="toggleDateFilter()">
                <i class="bi bi-calendar"></i>
                Filtrer par date
            </button>
        </div>

        <div class="filters-grid">
            <div class="form-group">
                <label for="codeUtil" class="form-label">Code Utilisateur</label>
                <input type="text" 
                       name="codeUtil" 
                       id="codeUtil" 
                       class="form-input" 
                       value="<?php echo e(request('codeUtil')); ?>">
            </div>

            <div class="form-group">
                <label for="codeDoc" class="form-label">Code Document</label>
                <input type="text" 
                       name="codeDoc" 
                       id="codeDoc" 
                       class="form-input" 
                       value="<?php echo e(request('codeDoc')); ?>">
            </div>
        </div>

        <div class="date-filter" id="date-filter">
            <div class="form-group">
                <label for="date_debut" class="form-label">De</label>
                <input type="date" 
                       name="date_debut" 
                       id="date_debut" 
                       class="form-input" 
                       value="<?php echo e(request('date_debut')); ?>">
            </div>

            <div class="form-group">
                <label for="date_fin" class="form-label">À</label>
                <input type="date" 
                       name="date_fin" 
                       id="date_fin" 
                       class="form-input" 
                       value="<?php echo e(request('date_fin')); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="search-btn">
                <i class="bi bi-search"></i>
                Rechercher
            </button>
            <a href="<?php echo e(route('reservations.index', ['tab' => $tab])); ?>" class="reset-btn">
                <i class="bi bi-arrow-clockwise"></i>
                Réinitialiser
            </a>
        </div>
    </form>
</div>

<div class="tabs">
    <a href="<?php echo e(route('reservations.index', array_merge(
        request()->except(['tab', 'page']), 
        ['tab' => 'attente']
    ))); ?>"
       class="tab-btn <?php echo e($tab === 'attente' ? 'active' : ''); ?>">
        En attente
    </a>

    <a href="<?php echo e(route('reservations.index', array_merge(
        request()->except(['tab', 'page']), 
        ['tab' => 'empruntes']
    ))); ?>"
       class="tab-btn <?php echo e($tab === 'empruntes' ? 'active' : ''); ?>">
        Empruntés
    </a>

    <a href="<?php echo e(route('reservations.index', array_merge(
        request()->except(['tab', 'page']), 
        ['tab' => 'historique']
    ))); ?>"
       class="tab-btn <?php echo e($tab === 'historique' ? 'active' : ''); ?>">
        Historique
    </a>
</div>

<?php if($tab === 'attente'): ?>
    <?php echo $__env->make('admin.reservations._attente', ['reservations' => $reservations], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php elseif($tab === 'empruntes'): ?>
    <?php echo $__env->make('admin.reservations._empruntes', ['reservations' => $reservations], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php else: ?>
    <?php echo $__env->make('admin.reservations._historique', ['reservations' => $reservations], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>

<?php if($reservations->hasPages()): ?>
<div class="pagination-container">
    <?php echo e($reservations->appends(request()->except('page'))->links()); ?>

</div>
<?php endif; ?>

<script>
    function toggleDateFilter() {
        const filter = document.getElementById('date-filter');
        filter.classList.toggle('show');
    }

    window.addEventListener('DOMContentLoaded', () => {
        const hasDate = '<?php echo e(request("date_debut") || request("date_fin")); ?>';
        if (hasDate) {
            document.getElementById('date-filter').classList.add('show');
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/reservations/index.blade.php ENDPATH**/ ?>
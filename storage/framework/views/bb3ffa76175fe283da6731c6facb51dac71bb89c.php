<?php $__env->startSection('title', 'Gestion des Réservations'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-color);
        margin: 0;
    }

    .alert-success {
        position: fixed;
        top: 1rem;
        right: 1rem;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        background: #4a6cf7;
        color: white;
        font-size: 0.875rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes  slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .filters-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .filters-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-input {
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        border-color: #4a6cf7;
        box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.1);
        outline: none;
    }

    .date-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: #4a6cf7;
        background: white;
        border: 2px solid #4a6cf7;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .date-filter-btn:hover {
        background: #4a6cf7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .date-filter-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .date-filter-btn i {
        font-size: 1rem;
    }

    .date-filter {
        display: none;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .date-filter.show {
        display: grid;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .search-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: white;
        background: #4a6cf7;
        border: 2px solid #4a6cf7;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .search-btn:hover {
        background: #3a5ce5;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .search-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: #4a6cf7;
        background: white;
        border: 2px solid #4a6cf7;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .reset-btn:hover {
        background: #4a6cf7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .reset-btn:active {
        transform: translateY(0);
        background: #4a6cf7;
        box-shadow: none;
    }

    .tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
        background: white;
        padding: 0.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .tab-btn {
        flex: 1;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        color: #4a6cf7;
        background: white;
        border: 2px solid #4a6cf7;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        text-decoration: none;
    }

    .tab-btn.active {
        color: white;
        background: #4a6cf7;
    }

    .tab-btn:hover:not(.active) {
        background: #4a6cf7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
    }

    .tab-btn:active {
        transform: translateY(0);
        box-shadow: none;
    }
</style>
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
    <a href="<?php echo e(route('reservations.index', array_merge(request()->query(), ['tab' => 'attente']))); ?>"
       class="tab-btn <?php echo e($tab === 'attente' ? 'active' : ''); ?>">
        En attente
    </a>

    <a href="<?php echo e(route('reservations.index', array_merge(request()->query(), ['tab' => 'empruntes']))); ?>"
       class="tab-btn <?php echo e($tab === 'empruntes' ? 'active' : ''); ?>">
        Empruntés
    </a>

    <a href="<?php echo e(route('reservations.index', array_merge(request()->query(), ['tab' => 'historique']))); ?>"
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

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/reservations/index.blade.php ENDPATH**/ ?>
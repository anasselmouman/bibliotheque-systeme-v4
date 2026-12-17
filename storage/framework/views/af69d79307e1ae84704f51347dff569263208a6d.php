<?php $__env->startSection('title', 'Utilisateurs'); ?>

<?php $__env->startSection('page-title', 'Gestion des utilisateurs'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/admin/modern-users.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-actions">
        <h2>Liste des utilisateurs</h2>
        <a href="<?php echo e(route('utilisateurs.create')); ?>" class="btn-add">
            <i class="bi bi-plus-lg"></i>
            <span>Ajouter un utilisateur</span>
        </a>
    </div>

    <div class="search-filters">
        <div class="search-container">
            <form method="GET" action="<?php echo e(route('utilisateurs.index')); ?>" class="search-form" id="search-form">
                <input type="text" 
                       name="cin" 
                       class="search-input"
                       placeholder="Rechercher"
                       value="<?php echo e(request('cin')); ?>">
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <div class="filter-box">
            <select class="filter-select" id="typeFilter">
                <option value="">Tous les types</option>
                <option value="admin" <?php echo e(request('type') == 'admin' ? 'selected' : ''); ?>>Administrateurs</option>
                <option value="employe" <?php echo e(request('type') == 'employe' ? 'selected' : ''); ?>>Employés</option>
                <option value="etudiant" <?php echo e(request('type') == 'etudiant' ? 'selected' : ''); ?>>Étudiants</option>
            </select>
        </div>
    </div>

    <form id="search-form" method="GET" action="<?php echo e(route('utilisateurs.index')); ?>" class="d-none"></form>

    <table class="users-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Code</th>
                <th>Type</th>
            </tr>
        </thead>

        <tbody>
        <?php if(count($utilisateurs)): ?>
            <?php $__currentLoopData = $utilisateurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $utilisateur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr onclick="window.location.href='<?php echo e(route('utilisateurs.show', $utilisateur->codeUtil)); ?>'">
                    <td><?php echo e($utilisateur->nom); ?></td>
                    <td><?php echo e($utilisateur->prenom); ?></td>
                    <td><?php echo e($utilisateur->codeUtil); ?></td>
                    <td>
                        <span class="user-badge <?php echo e($utilisateur->type); ?>">
                            <?php if($utilisateur->type == 'admin'): ?>
                                <i class="bi bi-shield-fill"></i>
                            <?php elseif($utilisateur->type == 'employe'): ?>
                                <i class="bi bi-person-badge-fill"></i>
                            <?php else: ?>
                                <i class="bi bi-mortarboard-fill"></i>
                            <?php endif; ?>
                            <?php echo e(ucfirst($utilisateur->type)); ?>

                        </span>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>Aucun utilisateur trouvé</p>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <?php echo e($utilisateurs->appends(request()->except('page'))->links()); ?>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Handle type filter
    document.getElementById('typeFilter').addEventListener('change', function() {
        const type = this.value;
        const params = new URLSearchParams(window.location.search);

        if (type) {
            params.set('type', type);
        } else {
            params.delete('type');
        }
        
        window.location.search = params.toString();
    });

    // Handle alert messages
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('hide');
                setTimeout(() => {
                    alert.remove();
                }, 400);
            }, 4000);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/admin/utilisateurs/index.blade.php ENDPATH**/ ?>
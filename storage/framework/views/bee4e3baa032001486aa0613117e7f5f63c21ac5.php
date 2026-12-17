<?php $__env->startSection('title', 'Utilisateurs'); ?>

<?php $__env->startSection('page-title', 'Gestion des utilisateurs'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/modern-users.css')); ?>">
    <style>
        .search-filters {
            margin-bottom: 24px;
        }

        .search-container {
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            max-width: 600px;
        }

        .search-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            border-color: #2196F3;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #4a6cf7;
            color: white;
            border: 2px solid #4a6cf7;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease;
            position: relative;
            text-decoration: none;
        }

        .btn-add:hover {
            background: #3a5ce5;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
        }

        .btn-add:active {
            transform: translateY(0);
            background: #4a6cf7;
            box-shadow: none;
        }

        .search-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #4a6cf7;
            color: white;
            border: 2px solid #4a6cf7;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease;
            position: relative;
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

        .search-btn i {
            font-size: 14px;
        }

        .filter-select {
            padding: 8px 12px;
            border: 2px solid #4a6cf7;
            border-radius: 4px;
            font-size: 14px;
            background-color: white;
            color: #4a6cf7;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-select:hover {
            background-color: #f8f9fa;
        }

        .filter-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.2);
        }

        @media (max-width: 768px) {
            .search-form {
                max-width: 100%;
            }
        }
    </style>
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
                <tr onclick="window.location='<?php echo e(route('utilisateurs.show', $utilisateur->codeUtil)); ?>'">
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
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme - Copy\resources\views/admin/utilisateurs/index.blade.php ENDPATH**/ ?>
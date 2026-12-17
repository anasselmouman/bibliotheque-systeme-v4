<?php $__env->startSection('title', 'Document Details'); ?>

<?php $__env->startSection('styles'); ?>
<link href="<?php echo e(asset('css/admin/documents-show.css')); ?>" rel="stylesheet">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <span class="message"><?php echo e(session('success')); ?></span>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span class="message"><?php echo e(session('error')); ?></span>
    </div>
<?php endif; ?>

<div class="document-container">
    <div class="document-image">
        <form action="<?php echo e(route('documents.updateImage', $document->codeDoc)); ?>" 
              method="POST" 
              enctype="multipart/form-data" 
              class="image-upload-form">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="file" 
                   name="image" 
                   id="imageInput" 
                   accept="image/*" 
                   class="image-input" 
                   onchange="this.form.submit()">
            <label for="imageInput" class="image-label">
                <?php
                    $imagePath = 'images/books/' . $document->codeDoc . '.jpg';
                    $hasImage = file_exists(public_path($imagePath));
                ?>
                <?php if($hasImage): ?>
                    <img src="<?php echo e(asset($imagePath)); ?>" alt="<?php echo e($document->titre); ?>" class="book-cover">
                <?php else: ?>
                    <div class="no-image">
                        <i class="bi bi-image"></i>
                        <span>Ajouter une image</span>
                    </div>
                <?php endif; ?>
            </label>
        </form>
        <a href="<?php echo e(route('reservations.index', ['codeDoc' => $document->codeDoc])); ?>" 
           class="action-btn action-btn-info mt-3">
            <i class="bi bi-book"></i>
            Voir les réservations
        </a>
    </div>

    <div class="document-content">
        <div class="document-header">
            <h1><?php echo e($document->titre); ?></h1>
            <div class="action-buttons">
                <a href="<?php echo e(route('documents.edit', ['codeDoc' => $document->codeDoc, 'domain' => $document->id_domaine])); ?>" 
                   class="action-btn action-btn-warning">
                    <i class="bi bi-pencil"></i>
                    Modifier
                </a>
                <form action="<?php echo e(route('documents.destroy', $document->codeDoc)); ?>" 
                      method="POST" 
                      style="display:inline-block;" 
                      onsubmit="return confirm('Supprimer ce document ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="action-btn action-btn-danger">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <div class="info-card">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Code</span>
                    <span class="info-value"><?php echo e($document->codeDoc); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Type</span>
                    <span class="info-value"><?php echo e($document->type); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Auteur</span>
                    <span class="info-value"><?php echo e($document->auteur); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Éditeur</span>
                    <span class="info-value info-value-multiline"><?php echo e($document->editeur); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Collection</span>
                    <span class="info-value info-value-multiline"><?php echo e($document->collection); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Domaine</span>
                    <span class="info-value"><?php echo e($document->domaine->domaine ?? '-'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Thème</span>
                    <span class="info-value"><?php echo e($document->theme->theme ?? '-'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="document-bottom-section">
    <h3 class="section-header">Exemplaires associés</h3>

    <?php if($document->exemplaires->isEmpty()): ?>
        <p>Aucun exemplaire trouvé.</p>
    <?php else: ?>
        <div class="exemplaires-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Numéro d'inventaire</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $document->exemplaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($ex->inv); ?></td>
                            <td>
                                <?php if($ex->disponible): ?>
                                    <span class="status-badge status-badge-success">Disponible</span>
                                <?php else: ?>
                                    <span class="status-badge status-badge-danger">Indisponible</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?php echo e(route('exemplaires.destroy', $ex->inv)); ?>" 
                                      method="POST" 
                                      onsubmit="return confirm('Supprimer cet exemplaire ?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="action-btn action-btn-danger">
                                        <i class="bi bi-trash"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="add-exemplaire-form">
        <h4 class="section-header">Ajouter un exemplaire</h4>
        <form method="POST" action="<?php echo e(route('exemplaires.store', $document->codeDoc)); ?>" class="form-grid">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="inv" class="form-label">Numéro d'inventaire</label>
                <input type="number" 
                       name="inv" 
                       id="inv" 
                       class="form-input <?php $__errorArgs = ['inv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> form-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       required>
                <?php $__errorArgs = ['inv'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error-message"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" class="submit-btn">Ajouter</button>
        </form>
    </div>
</div>

<a href="<?php echo e(route('documents.index')); ?>" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    Retour
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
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

<?php echo $__env->make('layouts.modern', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/admin/documents/show.blade.php ENDPATH**/ ?>
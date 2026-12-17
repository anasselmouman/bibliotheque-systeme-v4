<?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="book-card">
        <?php
            $imagePath = 'images/' . $document->codeDoc . '.jpg';
            $defaultImage = 'images/livreDefault.png';
            $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
        ?>
        
        <img src="<?php echo e($imageUrl); ?>" 
             class="book-image" 
             alt="<?php echo e($document->titre); ?>"
             onerror="this.src='<?php echo e(asset($defaultImage)); ?>'">
        
        <div class="book-content">
            <h3 class="book-title"><?php echo e($document->titre); ?></h3>
            <p class="book-author"><?php echo e($document->auteur); ?></p>
            
            <div class="book-actions">
                <?php
                    $userHasReserved = $reservedCodes->contains($document->codeDoc);
                ?>

                <?php if($userHasReserved): ?>
                    <button class="action-button success" disabled>
                        <i class="bi bi-check-circle"></i>
                        Réservé
                    </button>
                <?php elseif($document->available_count > 0): ?>
                    <form action="<?php echo e(route('user.books.reserve', $document->codeDoc)); ?>" 
                          method="POST" 
                          class="w-100">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="action-button primary w-100">
                            <i class="bi bi-bookmark-plus"></i>
                            Réserver
                        </button>
                    </form>
                <?php else: ?>
                    <button class="action-button disabled" disabled>
                        <i class="bi bi-x-circle"></i>
                        Indisponible
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php /**PATH C:\Users\surface\Desktop\projet de stage\bibliotheque-systeme\resources\views/users/books/partials/cards.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Livres'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/user/books.css')); ?>">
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

        </div>

        <div class="books-grid" id="booksGrid">
            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $imagePath = 'images/books/' . $document->codeDoc . '.jpg';
                    $defaultImage = 'images/livreDefault.png';
                    $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                    $userHasReserved = $reservedCodes->contains($document->codeDoc);
                ?>
                
                <?php echo $__env->make('users.books.partials.book-card', [
                    'document' => $document,
                    'imageUrl' => $imageUrl,
                    'defaultImage' => $defaultImage,
                    'userHasReserved' => $userHasReserved
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($documents->isEmpty()): ?>
            <div class="no-results">
                <i class="bi bi-book"></i>
                <p>Aucun livre trouvé</p>
            </div>
        <?php endif; ?>

        <div class="loading-spinner" id="loadingSpinner" style="display: none;">
            <div class="spinner"></div>
            <p>Chargement...</p>
        </div>

        <div class="error-message" id="errorMessage" style="display: none;">
            <i class="bi bi-exclamation-circle"></i>
            <p>Une erreur est survenue lors du chargement des livres.</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const booksGrid = document.getElementById('booksGrid');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const errorMessage = document.getElementById('errorMessage');
        
        let currentPage = 1,
            isLoading = false,
            hasMore = true;

        // Function to load more books
        async function loadMoreBooks() {
            if (isLoading || !hasMore) return;
            
            isLoading = true;
            loadingSpinner.style.display = 'block';
            errorMessage.style.display = 'none';
            
            try {
                const response = await fetch(`/user/books/load-more?page=${currentPage + 1}`);
                const data = await response.json();
                
                if (data.html) {
                    booksGrid.insertAdjacentHTML('beforeend', data.html);
                    currentPage++;
                    hasMore = data.hasMore;
                }
            } catch (error) {
                console.error('Error loading more books:', error);
                errorMessage.style.display = 'block';
            } finally {
                isLoading = false;
                loadingSpinner.style.display = 'none';
            }
        }

        // Infinite scroll handler
        function handleScroll() {
            const scrollPosition = window.innerHeight + window.scrollY;
            const documentHeight = document.documentElement.scrollHeight;
            
            if (scrollPosition >= documentHeight - 100) {
                loadMoreBooks();
            }
        }

        // Add scroll event listener
        window.addEventListener('scroll', handleScroll);
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/users/books/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Livres par domaine'); ?>

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/user/books.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="books-page">
        <div class="filter-section">
            <div class="filter-header" id="filterToggle">
                <h3>Filtrer les résultats</h3>
                <i class="bi bi-chevron-down"></i>
            </div>
            <div class="filter-content" id="filterContent">
                <form method="GET" action="<?php echo e(route('user.domaines.books', $domaine->id)); ?>" id="filterForm">
                    <div class="filter-group">
                        <label class="filter-label">Type de document</label>
                        <select name="type" class="filter-select">
                            <option value="">Tous les types</option>
                            <option value="livre" <?php echo e(request('type') == 'livre' ? 'selected' : ''); ?>>Livre</option>
                            <option value="rapport" <?php echo e(request('type') == 'rapport' ? 'selected' : ''); ?>>Rapport</option>
                            <option value="fascicule" <?php echo e(request('type') == 'fascicule' ? 'selected' : ''); ?>>Fascicule</option>
                            <option value="autre" <?php echo e(request('type') == 'autre' ? 'selected' : ''); ?>>Autre</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Catégorie</label>
                        <select name="theme" class="filter-select">
                            <option value="">Tous les catégories</option>
                            <?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($theme->id); ?>" <?php echo e(request('theme') == $theme->id ? 'selected' : ''); ?>>
                                    <?php echo e($theme->theme); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <button type="submit" class="filter-button">
                        <i class="bi bi-funnel-fill me-2"></i>
                        Appliquer les filtres
                    </button>
                </form>
            </div>
        </div>

        <div class="books-grid" id="booksGrid">
            <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $imagePath = 'images/books/' . $book->codeDoc . '.jpg';
                    $defaultImage = 'images/livreDefault.png';
                    $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                    $userHasReserved = $reservedCodes->contains($book->codeDoc);
                ?>
                
                <?php echo $__env->make('users.books.partials.book-card', [
                    'document' => $book,
                    'imageUrl' => $imageUrl,
                    'defaultImage' => $defaultImage,
                    'userHasReserved' => $userHasReserved
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="no-results" id="noResults" style="display: none;">
            <i class="bi bi-book"></i>
            <p>Aucun livre trouvé avec les filtres sélectionnés</p>
        </div>

        <div class="loading-spinner" id="loadingSpinner" style="display: none;">
            <div class="spinner"></div>
            <p>Chargement...</p>
        </div>

        <div class="error-message" id="errorMessage" style="display: none;">
            <i class="bi bi-exclamation-circle"></i>
            <p>Une erreur est survenue lors du chargement des livres.</p>
            <button class="retry-button" onclick="retryLoading()">
                <i class="bi bi-arrow-clockwise"></i>
                Réessayer
            </button>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const booksGrid = document.getElementById('booksGrid');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const errorMessage = document.getElementById('errorMessage');
        const noResults = document.getElementById('noResults');
        const filterForm = document.getElementById('filterForm');
        const filterToggle = document.getElementById('filterToggle');
        const filterContent = document.getElementById('filterContent');
        
        let currentPage = 1,
            isLoading = false,
            hasMore = true,
            currentType = "<?php echo e(request('type')); ?>",
            currentTheme = "<?php echo e(request('theme')); ?>",
            scrollTimeout = null;

        // Filter toggle functionality
        const isFilterOpen = localStorage.getItem('isFilterOpen') === 'true';
        if (isFilterOpen) {
            filterContent.classList.add('active');
            filterToggle.querySelector('i').classList.replace('bi-chevron-down', 'bi-chevron-up');
        }

        filterToggle.addEventListener('click', function() {
            filterContent.classList.toggle('active');
            const icon = this.querySelector('i');
            
            if (filterContent.classList.contains('active')) {
                icon.classList.replace('bi-chevron-down', 'bi-chevron-up');
                localStorage.setItem('isFilterOpen', 'true');
            } else {
                icon.classList.replace('bi-chevron-up', 'bi-chevron-down');
                localStorage.setItem('isFilterOpen', 'false');
            }
        });

        // Function to show/hide UI elements
        function updateUIState(loading = false, error = false, empty = false) {
            loadingSpinner.style.display = loading ? 'block' : 'none';
            errorMessage.style.display = error ? 'block' : 'none';
            noResults.style.display = empty ? 'block' : 'none';
            booksGrid.style.display = (!loading && !error && !empty) ? 'grid' : 'none';
        }

        // Function to load books with filters
        async function loadBooks(page = 1, append = false) {
            if (isLoading) return;
            
            isLoading = true;
            updateUIState(true, false, false);
            
            try {
                const url = new URL(`/user/domaines/<?php echo e($domaine->id); ?>/books`, window.location.origin);
                url.searchParams.set('page', page);
                if (currentType) url.searchParams.set('type', currentType);
                if (currentTheme) url.searchParams.set('theme', currentTheme);
                
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.html) {
                    if (!append) {
                        booksGrid.innerHTML = data.html;
                    } else {
                        booksGrid.insertAdjacentHTML('beforeend', data.html);
                    }
                    hasMore = data.hasMore;
                    
                    if (page === 1 && data.isEmpty) {
                        updateUIState(false, false, true);
                        hasMore = false; // Ensure loading stops when no results
                    } else {
                        updateUIState(false, false, false);
                    }
                } else {
                    // If no HTML content, treat as empty
                    if (page === 1) {
                        updateUIState(false, false, true);
                    }
                    hasMore = false;
                }
            } catch (error) {
                console.error('Error loading books:', error);
                updateUIState(false, true, false);
                hasMore = false; // Stop loading on error
            } finally {
                isLoading = false;
            }
        }

        // Function to load more books
        async function loadMoreBooks() {
            if (!hasMore || isLoading) return;
            await loadBooks(currentPage + 1, true);
            if (hasMore) { // Only increment page if we still have more to load
                currentPage++;
            }
        }

        // Debounced scroll handler
        function handleScroll() {
            if (scrollTimeout) {
                clearTimeout(scrollTimeout);
            }
            
            scrollTimeout = setTimeout(() => {
                const scrollPosition = window.innerHeight + window.scrollY;
                const documentHeight = document.documentElement.scrollHeight;
                
                if (scrollPosition >= documentHeight - 100) {
                    loadMoreBooks();
                }
            }, 150); // 150ms debounce
        }

        // Handle form submission
        filterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            currentType = this.querySelector('[name="type"]').value;
            currentTheme = this.querySelector('[name="theme"]').value;
            currentPage = 1;
            hasMore = true;
            
            // Update URL without page reload
            const url = new URL(window.location.href);
            if (currentType) url.searchParams.set('type', currentType);
            else url.searchParams.delete('type');
            if (currentTheme) url.searchParams.set('theme', currentTheme);
            else url.searchParams.delete('theme');
            window.history.pushState({}, '', url);
            
            await loadBooks(1, false);
        });

        // Retry loading function
        window.retryLoading = function() {
            loadBooks(currentPage, currentPage > 1);
        };

        // Add scroll event listener
        window.addEventListener('scroll', handleScroll);
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\surface\Desktop\project V.1\bibliotheque-systeme V.4\resources\views/users/books/domaine.blade.php ENDPATH**/ ?>
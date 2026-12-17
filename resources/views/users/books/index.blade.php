@extends('layouts.main')

@section('title', 'Livres')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/user/books.css') }}">
@endsection

@section('content')
    <div class="books-page">
        @if(session('success'))
            <div class="success-message" id="successMessage">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="books-header">

        </div>

        <div class="books-grid" id="booksGrid">
            @foreach($documents as $document)
                @php
                    $imagePath = 'images/books/' . $document->codeDoc . '.jpg';
                    $defaultImage = 'images/livreDefault.png';
                    $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                    $userHasReserved = $reservedCodes->contains($document->codeDoc);
                @endphp
                
                @include('users.books.partials.book-card', [
                    'document' => $document,
                    'imageUrl' => $imageUrl,
                    'defaultImage' => $defaultImage,
                    'userHasReserved' => $userHasReserved
                ])
            @endforeach
        </div>

        @if($documents->isEmpty())
            <div class="no-results">
                <i class="bi bi-book"></i>
                <p>Aucun livre trouvé</p>
            </div>
        @endif

        <div class="loading-spinner" id="loadingSpinner" style="display: none;">
            <div class="spinner"></div>
            <p>Chargement...</p>
        </div>

        <div class="error-message" id="errorMessage" style="display: none;">
            <i class="bi bi-exclamation-circle"></i>
            <p>Une erreur est survenue lors du chargement des livres.</p>
        </div>
    </div>
@endsection

@section('scripts')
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
@endsection

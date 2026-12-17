<div class="book-card">
    <img src="{{ $imageUrl }}" 
         class="book-image" 
         alt="{{ $document->titre }}"
         onerror="this.src='{{ asset($defaultImage) }}'">
    
    <div class="book-content">
        <h3 class="book-title">{{ $document->titre }}</h3>
        <p class="book-author">{{ $document->auteur }}</p>
        
        <div class="book-actions">
            @if($userHasReserved)
                <button class="action-button success" disabled>
                    <i class="bi bi-check-circle"></i>
                    Réservé
                </button>
            @elseif($document->available_count > 0)
                <form action="{{ route('user.books.reserve', $document->codeDoc) }}" 
                      method="POST" 
                      class="w-100">
                    @csrf
                    <button type="submit" class="action-button primary w-100">
                        <i class="bi bi-bookmark-plus"></i>
                        Réserver
                    </button>
                </form>
            @else
                <button class="action-button disabled" disabled>
                    <i class="bi bi-x-circle"></i>
                    Indisponible
                </button>
            @endif
        </div>
    </div>
</div>
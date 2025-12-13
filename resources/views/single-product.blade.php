@extends('layouts.app')

@section('title', isset($variety) ? $variety->name . ' - ' . $product->name : $product->name)

@section('content')

<div class="hero" style="padding: 2rem 0;">
    <div class="hero-content">
        @if(isset($variety))
            <h1>{{ $product->name }} - {{ $variety->name }}</h1>
        @else
            <h1>{{ $product->name }}</h1>
        @endif
        <p>{{ $product->description ?? 'Premium calligraphy product' }}</p>
    </div>
</div>

<section class="section single-product">
    <div class="product-details-grid">
        
        <div class="product-info-col">
            @php
                $image = $product->image ?? 'images/default.jpg';
                // If image is stored in resources `images/` folder use that, otherwise assume it's stored in storage (uploaded via filesystem)
                $imgSrc = str_starts_with($image, 'images/') ? asset($image) : asset('storage/' . ltrim($image, '/'));
            @endphp
            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="product-image-large-styled">
        </div>
        
        <div class="product-action-col">
            @if(isset($variety))
                <h2 class="product-title-large">{{ $variety->name }}</h2>
                
                <p class="product-price-large">
                    ${{ number_format($variety->price, 2) }}
                </p>
                
                @if($variety->stock > 0)
                    <p class="stock-available">
                        <i class="fas fa-check-circle"></i> In Stock: {{ $variety->stock }} available
                    </p>
                @else
                    <p class="stock-unavailable">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </p>
                @endif
                
                @if($variety->sku)
                    <p class="product-sku">SKU: {{ $variety->sku }}</p>
                @endif
            @else
                <h2 class="product-title-large">{{ $product->name }}</h2>
                
                <p class="product-price-large">
                    ${{ number_format($product->price, 2) }}
                </p>
            @endif
            
            <p class="product-description-large">
                {{ $product->description ?? 'Beautiful calligraphy product perfect for your creative needs.' }}
            </p>
            
            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="add-to-cart-form-large">
                @csrf 
                <button type="submit" class="btn btn-primary btn-lg add-to-cart-btn-large">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>
    
    <style>
        @media (max-width: 768px) {
            .product-details-grid {
                grid-template-columns: 1fr !important;
                gap: 2rem !important;
            }
        }
    </style>
    <!-- Reviews Section -->
    <div class="reviews-section-styled">
        <h3 class="reviews-title-styled">Customer Reviews</h3>
        
        <!-- Review Form -->
        <div class="review-form-container">
            <h4 class="review-form-title">Write a Review</h4>
            <form action="{{ route('review.store', $product->id) }}" method="POST" class="review-form">
                @csrf 
                
                <div class="form-group-styled">
                    <label for="reviewer_name" class="form-label">Your Name (Optional)</label>
                    <input type="text" id="reviewer_name" name="reviewer_name" class="form-input-styled">
                </div>
                
                <div class="form-group-styled">
                    <label for="review_comment" class="form-label">Your Review</label>
                    <textarea id="review_comment" name="comment" rows="4" required class="form-textarea-styled"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary review-submit-btn-styled">Submit Review</button>
            </form>
        </div>
        
        <!-- Reviews List -->
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif
        
        @if(isset($reviews) && count($reviews) > 0)
            <div class="reviews-list">
                @foreach($reviews as $review)
                    <div class="review-item-card">
                        <div>
                            <span class="review-author">
                                {{ is_object($review) ? ($review->reviewer_name ?? 'Anonymous') : ($review['user_name'] ?? 'Anonymous') }}
                            </span>
                        </div>
                        @if(is_object($review) && isset($review->rating))
                            <div class="review-stars">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </div>
                        @endif
                        <p class="review-text">
                            {{ is_object($review) ? $review->comment : $review['comment'] }}
                        </p>
                        @if(is_object($review) && isset($review->created_at))
                            <span class="review-timestamp">
                                {{ $review->created_at->format('M d, Y') }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="no-reviews-message">
                No reviews yet. Be the first to share your thoughts!
            </p>
        @endif
    </div>
</section>

@endsection

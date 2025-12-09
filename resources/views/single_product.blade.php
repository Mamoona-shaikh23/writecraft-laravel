@extends('layouts.app')

@section('title', isset($variety) ? $variety->name . ' - ' . $product->name : $product->name)

@section('content')

<div class="hero" style="padding: 2rem 0;">
    <div class="hero-content">
        @if(isset($variety))
            <h1>{{ $product->name }} - {{ $variety->name }}</h1>
            <p>{{ $product->description ?? 'Premium calligraphy product' }}</p>
        @else
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->description ?? 'Premium calligraphy product' }}</p>
        @endif
    </div>
</div>

<section class="section single-product">
    <div class="product-details-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem; max-width: 1200px; margin-left: auto; margin-right: auto;">
        
        <div class="product-info-col">
            <img src="{{ asset($product->image ?? 'images/default.jpg') }}" alt="{{ $product->name }}" class="product-image-large" style="width: 100%; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        </div>
        
        <div class="product-action-col">
            @if(isset($variety))
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">{{ $variety->name }}</h2>
                
                <p class="product-price" style="font-size: 2.5rem; color: #4a90e2; font-weight: bold; margin-bottom: 1.5rem;">
                    ${{ number_format($variety->price, 2) }}
                </p>
            @else
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">{{ $product->name }}</h2>
                
                <p class="product-price" style="font-size: 2.5rem; color: #4a90e2; font-weight: bold; margin-bottom: 1.5rem;">
                    ${{ number_format($product->price, 2) }}
                </p>
            @endif
            
            <p class="product-description" style="line-height: 1.8; color: #555; margin-bottom: 2rem;">
                {{ $product->description ?? 'Beautiful calligraphy product perfect for your creative needs.' }}
            </p>
            
            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="add-to-cart-form" style="margin-bottom: 1rem;">
                @csrf 
                <button type="submit" class="btn btn-primary btn-lg add-to-cart-btn" style="width: 100%; padding: 1rem; background: #4a90e2; color: white; border: none; border-radius: 5px; font-size: 1.1rem; cursor: pointer; transition: background 0.3s; font-weight: 600;">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>
    
    <style>
        @media (max-width: 768px) {
            .product-details-container {
                grid-template-columns: 1fr !important;
                gap: 2rem !important;
            }
        }
    </style>
    
    <!-- Reviews Section -->
    <div class="product-reviews-section" style="margin-top: 4rem;">
        <h3 style="font-size: 1.8rem; margin-bottom: 2rem; border-bottom: 2px solid #4a90e2; padding-bottom: 0.5rem;">Customer Reviews</h3>
        
        <!-- Review Form -->
        <div class="review-submission-form-container" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-bottom: 3rem;">
            <h4 style="margin-bottom: 1.5rem;">Write a Review</h4>
            <form action="{{ route('review.store', $product->id) }}" method="POST" class="review-form">
                @csrf 
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="reviewer_name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Your Name (Optional)</label>
                    <input type="text" id="reviewer_name" name="reviewer_name" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="review_comment" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Your Review</label>
                    <textarea id="review_comment" name="comment" rows="4" required class="form-textarea" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary review-submit-btn" style="padding: 0.75rem 2rem; background: #4a90e2; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">Submit Review</button>
            </form>
        </div>
        
        <!-- Reviews List -->
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
                {{ session('success') }}
            </div>
        @endif
        
        @if(isset($reviews) && count($reviews) > 0)
            <div class="reviews-list">
                @foreach($reviews as $review)
                    <div class="review-item" style="background: white; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <div style="margin-bottom: 0.5rem;">
                            <span style="font-weight: 600; color: #333;">
                                {{ is_object($review) ? ($review->reviewer_name ?? 'Anonymous') : ($review['user_name'] ?? 'Anonymous') }}
                            </span>
                        </div>
                        <p class="review-comment" style="line-height: 1.6; color: #555;">
                            {{ is_object($review) ? $review->comment : $review['comment'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="no-reviews" style="text-align: center; color: #999; padding: 2rem; background: #f8f9fa; border-radius: 10px;">
                No reviews yet. Be the first to share your thoughts!
            </p>
        @endif
    </div>
</section>

@endsection

@extends('layouts.app')

@section('title', is_object($category) ? $category->name : $category['name'])

@section('content')

<div class="hero" style="padding: 2rem 0;">
    <div class="hero-content">
        <h1>{{ is_object($category) ? $category->name : $category['name'] }}</h1>
        @if(is_object($category) && isset($category->description))
            <p>{{ $category->description }}</p>
        @else
            <p>Explore our premium collection</p>
        @endif
    </div>
</div>

<section class="section">
    <div class="home-products">
        @forelse($products as $product)
            @php
                $categorySlug = is_object($category) ? $category->slug : $category['slug'];
                $productId = is_object($product) ? $product->id : $product['id'];
                $productName = is_object($product) ? $product->name : $product['name'];
                $productPrice = is_object($product) ? $product->price : $product['price'];
                $productImage = is_object($product) ? $product->image : ($product['image'] ?? 'images/default.jpg');
            @endphp
            
            <div class="home-product-card">
                <a href="{{ route('product.show', $productId) }}" style="text-decoration: none; color: inherit;">
                    <img src="{{ asset($productImage) }}" alt="{{ $productName }}" class="home-product-image">
                    <h3 class="home-product-title">{{ $productName }}</h3>
                    @if(is_object($product) && isset($product->description))
                        <p>{{ Str::limit($product->description, 80) }}</p>
                    @else
                        <p>Click to view product details</p>
                    @endif
                    <span class="home-product-price">${{ number_format($productPrice, 2) }}</span>
                </a>
                
                <form action="{{ route('cart.add', $productId) }}" method="POST" style="margin-top: 1rem;">
                    @csrf
                    <button type="submit" style="width: 100%; padding: 0.75rem; background: #4a90e2; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: 500; transition: background 0.3s;">
                        Add to Cart
                    </button>
                </form>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <p style="color: #666; font-size: 1.1rem;">No products available in this category.</p>
            </div>
        @endforelse
    </div>
</section>

@endsection

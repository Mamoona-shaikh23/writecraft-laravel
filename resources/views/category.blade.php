@extends('layouts.app')

@section('title', $pageTitle ?? 'All Products & Categories')

@section('content')

<section class="section">

    <h2 class="section-title">{{ $pageTitle ?? 'Our Calligraphy Collections' }}</h2>

    {{-- ---------------------------------------
        1. CATEGORY VIEW (when viewing one category)
    ----------------------------------------- --}}
    @if(isset($category) && isset($products))

        <a href="{{ url('/categories') }}" class="back-button">← Back to All Collections</a>

        <div class="products-grid">

            @forelse($products as $product)
                <div class="product-card">

                    <a href="{{ route('product.show', $product['id']) }}">
                        <img src="{{ asset('images/' . ($product['image'] ?? 'default.webp')) }}"
                             alt="{{ $product['name'] }}"
                             class="product-image">
                        <h3 class="product-title">{{ $product['name'] }}</h3>
                    </a>

                    <form action="{{ url('/cart/add/' . $product['id']) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm add-to-cart">
                            Add to Cart
                        </button>
                    </form>

                </div>
            @empty
                <p>No products found in this category.</p>
            @endforelse

        </div>


    {{-- ---------------------------------------
        2. ALL CATEGORIES VIEW
    ----------------------------------------- --}}
    @elseif(isset($mockCategories))

        <div class="products-grid">

            @foreach($mockCategories as $cat)
                <a href="{{ url('/categories/' . $cat['slug']) }}" class="category-card">

                    <img src="{{ asset('images/' . ($cat['image'] ?? 'default_category.png')) }}"
                         alt="{{ $cat['name'] }}"
                         class="category-image">

                    <h3 class="category-title">{{ $cat['name'] }}</h3>
                    <span class="category-explore">Explore</span>
                </a>
            @endforeach

        </div>


    {{-- ---------------------------------------
        3. ALL PRODUCTS VIEW (fallback)
    ----------------------------------------- --}}
    @elseif(isset($allProducts))

        <div class="home-products" id="product-grid">

            @foreach($allProducts as $product)
                <div class="home-product-card">

                    <a href="{{ route('product.show', $product['id']) }}">
                        <img src="{{ asset('images/' . ($product['image'] ?? 'default.webp')) }}"
                             alt="{{ $product['name'] }}"
                             class="home-product-image">
                        <h3 class="home-product-title">{{ $product['name'] }}</h3>
                    </a>

                    <p>{{ $product['description'] ?? 'Premium calligraphy supply.' }}</p>

                    <span class="home-product-price">
                        Price: {{ $product['price'] ?? 'N/A' }}
                    </span>

                    <form action="{{ url('/cart/add/' . $product['id']) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm add-to-cart">
                            Add to Cart
                        </button>
                    </form>

                </div>
            @endforeach

        </div>

    @endif

</section>

@endsection

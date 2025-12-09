@extends('layouts.app')

@section('title', 'Categories')

@section('content')

    <div class="category-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 2rem; margin-top: 2rem;">
        <h1 style="color: #fff; font-size: 2rem; font-weight: bold;">All Calligraphy Products</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success" style="margin-left: auto; background: #27ae60; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-weight: 500; font-size: 1rem; display: inline-flex; align-items: center; gap: 0.5rem; width: auto; max-width: fit-content;">
            <i class="fas fa-plus-circle"></i> Add New Category
        </a>
    </div>

<section class="section">

    <div class="home-products">
        @forelse($categories as $category)
            <a href="{{ route('category.show', is_object($category) ? $category->slug : $category['slug']) }}" class="home-product-card" style="text-decoration: none; color: inherit;">
                @if(is_object($category) && isset($category->image))
                    <img src="{{ str_starts_with($category->image, 'images/') ? asset($category->image) : asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="home-product-image">
                @elseif(is_array($category) && isset($category['image']))
                    <img src="{{ asset($category['image']) }}" alt="{{ $category['name'] }}" class="home-product-image">
                @else
                    <img src="{{ asset('images/default-category.jpg') }}" alt="Category" class="home-product-image">
                @endif
                
                <h3 class="home-product-title">
                    @if(is_object($category))
                        {{ $category->name }}
                    @else
                        {{ $category['name'] }}
                    @endif
                </h3>
                
                @if(is_object($category) && isset($category->description))
                    <p>{{ Str::limit($category->description, 80) }}</p>
                @else
                    <p>Explore our collection of premium {{ is_object($category) ? $category->name : $category['name'] }}</p>
                @endif
                
                @if(is_object($category) && isset($category->products_count))
                    <span class="home-product-price">{{ $category->products_count }} Products</span>
                @else
                    <span class="home-product-price">View Collection</span>
                @endif
            </a>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <p style="color: #666; font-size: 1.1rem;">No categories available yet.</p>
            </div>
        @endforelse
    </div>
</section>

@endsection

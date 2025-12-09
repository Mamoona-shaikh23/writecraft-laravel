@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="hero" style="padding: 2rem 0;">
    <div class="hero-content" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        <div>
            <h1>{{ $product->name }}</h1>
            <p>Choose your preferred option</p>
        </div>
        <a href="#" class="btn btn-success" style="background: #27ae60; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem; width: auto; max-width: fit-content;">
            <i class="fas fa-plus-circle"></i> Add New Variety
        </a>
    </div>
</div>

<section class="section">
    <div class="home-products">
        @forelse($product->varieties as $variety)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-2">{{ $variety->name }}</h3>
                
                <p class="text-2xl font-bold text-blue-600 mb-4">${{ number_format($variety->price, 2) }}</p>
                
                @if($variety->stock > 0)
                    <p class="text-green-600 mb-4">In Stock: {{ $variety->stock }} available</p>
                @else
                    <p class="text-red-600 mb-4">Out of Stock</p>
                @endif
                
                @if($variety->sku)
                    <p class="text-sm text-gray-500 mb-4">SKU: {{ $variety->sku }}</p>
                @endif
                
                <a href="{{ route('product.single', $variety->id) }}" 
                   class="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition w-full text-center">
                    View Details
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-600 text-lg mb-4">No varieties available for this product yet.</p>
                <p class="text-sm text-gray-500">Please check back later or contact us for more information.</p>
            </div>
        @endforelse
    </div>

    <!-- Product Description -->
    @if(isset($product->description))
        <div class="mt-12 bg-gray-50 p-6 rounded-lg">
            <h2 class="text-2xl font-bold mb-4">About This Product</h2>
            <p class="text-gray-700">{{ $product->description }}</p>
        </div>
    @endif
</div>
@endsection

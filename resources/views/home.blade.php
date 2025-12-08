@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="hero">
    <div class="hero-content">
        <h1>Master the Art of Penmanship</h1>
        <p>Premium Calligraphy Tools and Supplies</p>
    </div>
</div>

<section class="section">
    <h2 class="section-title">Featured Products</h2>
    <div class="home-products" id="featured-products-container">

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('images/Classic_Dip_Pen_Set.webp') }}" alt="Dip Pen Set" class="home-product-image">
            <h3 class="home-product-title">Classic Dip Pen Set</h3>
            <p>Perfect for beginners and professionals to create elegant calligraphy strokes.</p>
            <span class="home-product-price">  $14.99</span>
        </a>

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('images/Vibrant_Ink_Collection.webp') }}" alt="Colored Ink Set" class="home-product-image">
            <h3 class="home-product-title">Vibrant Ink Collection</h3>
            <p>A set of richly colored inks to bring your artwork to life.</p>
            <span class="home-product-price">  $13.00</span>
        </a>

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('images/Smooth_Paper_Pad.jpg') }}" alt="Premium Paper Pad" class="home-product-image">
            <h3 class="home-product-title">Smooth Paper Pad (A4)</h3>
            <p>High-quality paper ideal for ink flow and smooth calligraphy writing.</p>
            <span class="home-product-price">  $18.00</span>
        </a>

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('images/Elegant_Brush_Pen_Set.jpg') }}" alt="Brush Pen Set" class="home-product-image">
            <h3 class="home-product-title">Elegant Brush Pen Set</h3>
        <p>Flexible brush pens designed for beautiful lettering and illustrations.</p>
            <span class="home-product-price"> $100.0</span>
        </a>

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
           <img src="{{ asset('images/Jet_Black_Ink_Bottle.jpg') }}" alt="Black Ink Bottle" class="home-product-image">
            <h3 class="home-product-title">Jet Black Ink Bottle</h3>
            <p>Deep black ink for crisp, sharp lines and long-lasting results.</p>
            <span class="home-product-price">$12.00</span>
        </a>

        <a href="{{ route('categories.index') }}" class="home-product-card" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('images/Calligraphy_Starter_Kit.avif') }}" alt="Calligraphy Starter Kit" class="home-product-image">
            <h3 class="home-product-title">Calligraphy Starter Kit</h3>
            <p>All-in-one kit to start your calligraphy journey with ease.</p>
            <span class="home-product-price"> $18.00</span>
        </a>

    </div>

</section>

@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - WriteCraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <h1>WriteCraft</h1>
        <nav class="admin-nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('categories.index') }}">Contact</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="admin-container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="admin-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>WriteCraft</h4>
                <p>Crafting the finest tools for the modern calligrapher and artist.</p>
            </div>
            <div class="footer-section">
                <h4>Shop</h4>
                <a href="{{ route('categories.index') }}">All Products</a>
                <a href="{{ route('cart.index') }}">View Cart</a>
                <a href="#">Checkout</a>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <a href="#">Contact Us</a>
                <a href="#">Shipping & Returns</a>
                <a href="#">FAQs</a>
            </div>
        </div>
        <div class="footer-bottom">
            © 2025 WriteCraft. All rights reserved.
        </div>
    </footer>
</body>
</html>

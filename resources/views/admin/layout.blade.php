<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - WriteCraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1f2e;
            color: #fff;
        }

        /* Header */
        .admin-header {
            background: #2c3e50;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .admin-header h1 {
            font-size: 1.5rem;
            color: #fff;
        }

        .admin-nav {
            display: flex;
            gap: 2rem;
        }

        .admin-nav a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: #fff;
        }

        /* Main Container */
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h2 {
            font-size: 1.8rem;
            color: #fff;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        /* Table */
        .admin-table {
            width: 100%;
            background: #2c3e50;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }

        .admin-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: #34495e;
        }

        .admin-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .admin-table td {
            padding: 1rem;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }

        .admin-table tbody tr:hover {
            background: #34495e;
        }

        /* Form */
        .admin-form {
            background: #2c3e50;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ecf0f1;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #34495e;
            border-radius: 5px;
            background: #1a1f2e;
            color: #fff;
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: #3498db;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #27ae60;
            color: white;
        }

        .alert-danger {
            background: #e74c3c;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Footer */
        .admin-footer {
            background: #2c3e50;
            padding: 2rem;
            margin-top: 4rem;
            text-align: center;
            color: #7f8c8d;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            text-align: left;
        }

        .footer-section h4 {
            color: #fff;
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #7f8c8d;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
        }

        .footer-section a:hover {
            color: #fff;
        }

        .footer-bottom {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #34495e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-nav {
                gap: 1rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .admin-table {
                overflow-x: auto;
            }
        }
    </style>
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

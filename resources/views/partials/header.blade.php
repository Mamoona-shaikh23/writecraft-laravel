
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-content">
                <a href="{{ url('/') }}" class="logo">WriteCraft</a>
                
                <nav class="nav-links">
                    <a href="{{ url('/') }}" class="nav-link @if(Request::is('/')) active @endif">Home</a>
                    <a href="{{ url('/categories') }}" class="nav-link @if(Request::is('categories*')) active @endif">Categories</a>
                    <a href="{{ url('/contact') }}" class="nav-link @if(Request::is('contact')) active @endif">Contact</a>
                    
                    <a href="{{ url('/cart') }}" class="cart-icon" style="position: relative;">
                        <i class="fas fa-shopping-cart"></i>
                        @php
                            $cartCount = App\Http\Controllers\ShopController::getCartCount();
                        @endphp
                        @if($cartCount > 0)
                            <span style="position: absolute; top: -8px; right: -8px; background: #e74c3c; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span style="position: absolute; top: -8px; right: -8px; background: #95a5a6; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">
                                0
                            </span>
                        @endif
                    </a>
                </nav>
                
                <button id="mobile-menu-btn" class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="mobile-menu" style="display: none;">
            <div class="mobile-menu-content">
                <a href="{{ url('/') }}" class="nav-link">Home</a>
                <a href="{{ url('/categories') }}" class="nav-link">Categories</a>
                <a href="{{ url('/contact') }}" class="nav-link">Contact</a>
                <a href="{{ route('cart.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-shopping-cart"></i> Cart
                    @php
                        $cartCount = App\Http\Controllers\ShopController::getCartCount();
                    @endphp
                    <span style="background: {{ $cartCount > 0 ? '#e74c3c' : '#95a5a6' }}; color: white; border-radius: 12px; padding: 0.2rem 0.5rem; font-size: 0.75rem; font-weight: bold;">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        </div>
    </header>


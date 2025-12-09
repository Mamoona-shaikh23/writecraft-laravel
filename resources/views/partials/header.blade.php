
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-content">
                <a href="{{ url('/') }}" class="logo">WriteCraft</a>

                <div class="search-container" style="position: relative; flex: 1; max-width: 400px; margin: 0 2rem;">
                    <input type="text" id="search-input" placeholder="Search products..." style="width: 100%; padding: 0.5rem 1rem; border-radius: 20px; border: 1px solid #ddd; outline: none;">
                    <div id="search-results" style="position: absolute; top: 100%; left: 0; width: 100%; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 10px 10px; max-height: 300px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"></div>
                </div>
                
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const searchResults = document.getElementById('search-results');
            let timeout = null;

            searchInput.addEventListener('keyup', function() {
                clearTimeout(timeout);
                const query = this.value;

                if (query.length < 2) {
                    searchResults.style.display = 'none';
                    searchResults.innerHTML = '';
                    return;
                }

                timeout = setTimeout(function() {
                    fetch(`{{ route('search') }}?query=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            searchResults.innerHTML = '';
                            if (data.length > 0) {
                                searchResults.style.display = 'block';
                                data.forEach(product => {
                                    const item = document.createElement('a');
                                    item.href = product.url;
                                    item.style.cssText = 'display: flex; align-items: center; padding: 10px; text-decoration: none; color: #333; border-bottom: 1px solid #eee; transition: background 0.2s;';
                                    item.onmouseover = function() { this.style.background = '#f9f9f9'; };
                                    item.onmouseout = function() { this.style.background = 'white'; };
                                    
                                    item.innerHTML = `
                                        <img src="${product.image}" alt="${product.name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                                        <div>
                                            <div style="font-weight: 600; font-size: 0.9rem;">${product.name}</div>
                                            <div style="color: #666; font-size: 0.8rem;">$${product.price}</div>
                                        </div>
                                    `;
                                    searchResults.appendChild(item);
                                });
                            } else {
                                searchResults.style.display = 'block';
                                searchResults.innerHTML = '<div style="padding: 10px; color: #666; text-align: center;">No results found</div>';
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }, 300); // Debounce
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
            });
        });
    </script>


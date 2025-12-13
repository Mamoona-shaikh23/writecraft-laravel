
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-content">
                <a href="{{ url('/') }}" class="logo">WriteCraft</a>

                <div class="search-container-inline">
                    <input type="text" id="search-input" placeholder="Search products..." class="search-input">
                    <div id="search-results" class="search-results-dropdown"></div>
                </div>
                
                <nav class="nav-links">
                    <a href="{{ url('/') }}" class="nav-link @if(Request::is('/')) active @endif">Home</a>
                    <a href="{{ url('/categories') }}" class="nav-link @if(Request::is('categories*')) active @endif">Categories</a>
                    <a href="{{ url('/contact') }}" class="nav-link @if(Request::is('contact')) active @endif">Contact</a>
                    
                    <a href="{{ url('/cart') }}" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        @php
                            $cartCount = App\Http\Controllers\ShopController::getCartCount();
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge cart-badge-active">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span class="cart-badge cart-badge-inactive">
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
                <a href="{{ route('cart.index') }}" class="nav-link mobile-cart-link">
                    <i class="fas fa-shopping-cart"></i> Cart
                    @php
                        $cartCount = App\Http\Controllers\ShopController::getCartCount();
                    @endphp
                    <span class="mobile-cart-badge" style="background: {{ $cartCount > 0 ? '#e74c3c' : '#95a5a6' }};">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        </div>
    </header>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            // Toggle menu on button click
            mobileMenuBtn.addEventListener('click', function() {
                if (mobileMenu.style.display === 'none') {
                    mobileMenu.style.display = 'block';
                } else {
                    mobileMenu.style.display = 'none';
                }
            });

            // Close menu when clicking on a link
            const menuLinks = mobileMenu.querySelectorAll('.nav-link');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.style.display = 'none';
                });
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.style.display = 'none';
                }
            });
        });

        // Search functionality
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        let timeout = null;

        searchInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const query = this.value;

            if (query.length < 1) {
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
                                item.className = 'search-result-item';
                                item.innerHTML = `
                                    <img src="${product.image}" alt="${product.name}" class="search-result-image">
                                    <div>
                                        <div class="search-result-name">${product.name}</div>
                                        <div class="search-result-price">$${product.price}</div>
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
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    </script>
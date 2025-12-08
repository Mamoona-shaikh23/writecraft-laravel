<footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>WriteCraft</h3>
                <p>Curating the finest tools for the modern calligrapher and artist.</p>
            </div>
            
            <div class="footer-column">
                <h4>Shop</h4>
                <ul>
                    <li><a href="{{ url('/categories') }}">All Products</a></li>
                    <li><a href="{{ url('/cart') }}">View Cart</a></li>
                    <li><a href="{{ url('/checkout') }}">Checkout</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Support</h4>
                <ul>
                    <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    <li><a href="#">Shipping & Returns</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            
        
        <div class="footer-bottom">
            &copy; {{ date('Y') }} WriteCraft. All rights reserved.
        </div>
    </footer>
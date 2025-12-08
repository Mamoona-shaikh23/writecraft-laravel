/**
 * MPA-COMPATIBLE JAVASCRIPT
 * This file contains only client-side interactions and features that enhance the UI,
 * but do NOT manage navigation, product data, or page rendering.
 * All navigation and content rendering is handled by Laravel Blade and PHP Controllers.
 */

// Global UI elements
const cartCountElements = document.querySelectorAll('.cart-count');
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

// --- Helper Functions (Simulating client-side state for demonstration) ---
// Get cart from localStorage
// --- Helper functions ---
function getCart() {
  return JSON.parse(localStorage.getItem('cart') || '[]');
}

function saveCart(cart) {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartCount() {
  const cart = getCart();
  const total = cart.reduce((sum, item) => sum + item.quantity, 0);
  document.querySelectorAll('.cart-count').forEach(el => el.textContent = total);
}

function renderCart() {
  const cart = getCart();
  const container = document.getElementById('cart-container');
  if (!container) return;
  container.innerHTML = '';

  if (cart.length === 0) {
    container.innerHTML = `
      <div class="cart-empty">
        <i class="fas fa-shopping-cart"></i>
        <p>Your cart is empty. Add some products!</p>
        <a href="/" class="btn btn-primary">Start Shopping</a>
      </div>`;
    return;
  }

  let total = 0;
  cart.forEach((item, index) => {
    const subtotal = item.price * item.quantity;
    total += subtotal;

    const div = document.createElement('div');
    div.className = 'cart-item';
    div.innerHTML = `
      <img src="${item.image}" alt="${item.name}" class="cart-item-image">
      <div class="cart-item-details">
        <h4>${item.name}</h4>
        <p>$${item.price.toFixed(2)} each</p>
      </div>
      <div class="quantity-controls">
        <button onclick="updateQuantity(${index}, -1)">-</button>
        <span>${item.quantity}</span>
        <button onclick="updateQuantity(${index}, 1)">+</button>
      </div>
      <div class="cart-item-subtotal">
        <span>$${subtotal.toFixed(2)}</span>
        <button onclick="removeFromCart(${index})">Remove</button>
      </div>
    `;
    container.appendChild(div);
  });

  const summary = document.createElement('div');
  summary.className = 'cart-summary';
  summary.innerHTML = `
    <div class="total-row">
      <span>Total:</span>
      <span>$${total.toFixed(2)}</span>
    </div>
    <a href="/checkout" class="btn btn-primary">Proceed to Checkout</a>
  `;
  container.appendChild(summary);
}

function updateQuantity(index, delta) {
  const cart = getCart();
  cart[index].quantity += delta;
  if (cart[index].quantity <= 0) cart.splice(index, 1);
  saveCart(cart);
  updateCartCount();
  renderCart();
}

function removeFromCart(index) {
  const cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
  updateCartCount();
  renderCart();
}

function addToCart(id, name, price, image) {
  const cart = getCart();
  const existing = cart.find(item => item.id === id);
  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({id, name, price, image, quantity: 1});
  }
  saveCart(cart);
  updateCartCount();
}

document.addEventListener('DOMContentLoaded', () => {
  renderCart();
  updateCartCount();
});

// Find a product's base data for the cart simulation
// NOTE: In a real MPA, the Laravel controller would handle this lookup.
// This function exists only to provide a name/price for the localStorage cart array.
function findProductData(id) {
    // Since we removed all product data, we use a placeholder or check the DOM.
    // Assuming the product page has the necessary details via Blade templates.
    const name = document.getElementById('single-product-title')?.textContent || 'Product ' + id;
    const priceText = document.getElementById('single-product-price')?.textContent;
    const price = priceText ? parseFloat(priceText.replace('$', '')) : 100.00;
    const image = document.getElementById('single-product-image')?.src || 'https://placehold.co/100';

    return { id, name, price, image, quantity: 1 };
}

// --- Core Functionality ---

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize global cart count
    updateCartCount();

    // 2. Mobile menu toggle (works on every page where the element exists)
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.style.display = mobileMenu.style.display === 'none' ? 'block' : 'none';
        });
    }

    // 3. "Add to Cart" button simulation (works primarily on single_product.blade.php)
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', () => {
            const productId = addToCartBtn.getAttribute('data-product-id');
            const productData = findProductData(productId);

            let cart = getCart();
            const existingItemIndex = cart.findIndex(item => item.id == productId);

            if (existingItemIndex > -1) {
                cart[existingItemIndex].quantity += 1;
            } else {
                cart.push({ ...productData, quantity: 1 });
            }

            saveCart(cart);
            updateCartCount();
            alert(`"${productData.name}" added to cart!`);
        });
    }

    // 4. Star Rating Submission (works primarily on single_product.blade.php)
    const reviewForm = document.getElementById('review-form');
    const ratingStarsContainer = document.getElementById('rating-stars');
    let currentRating = 5;

    function updateRatingStarsDisplay() {
        document.querySelectorAll('.star-btn').forEach((btn, index) => {
            if (index < currentRating) {
                btn.innerHTML = '<i class="fas fa-star"></i>';
                btn.classList.add('active');
            } else {
                btn.innerHTML = '<i class="far fa-star"></i>';
                btn.classList.remove('active');
            }
        });
    }

    if (ratingStarsContainer) {
        // Attach click handlers to stars
        ratingStarsContainer.querySelectorAll('.star-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                currentRating = parseInt(btn.getAttribute('data-rating'));
                updateRatingStarsDisplay();
            });
        });

        // Review form submission (Simulation)
        reviewForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            // In a real MPA, you would submit this form data to a Laravel route.
            alert(`Review submitted successfully with a ${currentRating}-star rating! (Data not saved)`);
            reviewForm.reset();
            currentRating = 5;
            updateRatingStarsDisplay();
        });

        // Initial setup
        updateRatingStarsDisplay();
    }

    // 5. Checkout Form Submission (works primarily on checkout.blade.php)
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Check HTML5 validation first
            if (!checkoutForm.checkValidity()) {
                 alert('Please fill in all required fields.');
                 return;
            }

            // In a real MPA, you would submit this form data to a Laravel route.
            alert('Order completed successfully! Thank you for your purchase.');
            
            // Clear simulated cart state upon successful checkout
            localStorage.removeItem('cart');
            updateCartCount();
            
            // In a real MPA, Laravel would redirect you to a success page.
            // Since this is JS-only, we just reload or redirect (commented out).
            // window.location.href = '/order-success'; 
        });
    }
    
    // 6. Contact Form Submission (works primarily on contact.blade.php)
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Message sent successfully!');
            contactForm.reset();
        });
    }
    
    // 7. Cart page quantity/remove simulation (Works on cart.blade.php)
    // NOTE: This logic is tricky for an MPA because Blade renders the final HTML.
    // The previous cart functions were inline onclicks. We'll add them back below 
    // to handle dynamic local storage simulation on the cart page.
    
    // Make utility functions available globally for inline onclick (for cart page logic)
    window.updateQuantity = (index, change) => {
        let cart = getCart();
        cart[index].quantity += change;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        saveCart(cart);
        updateCartCount();
        // Reload the cart page to reflect changes
        window.location.reload(); 
    };

    window.removeFromCart = (index) => {
        let cart = getCart();
        cart.splice(index, 1);
        saveCart(cart);
        updateCartCount();
        // Reload the cart page to reflect changes
        window.location.reload();
    };
});

document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Cart Count Function (Must exist) ---
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        const cartBadge = document.querySelector('.cart-badge');
        
        if (cartBadge) {
            cartBadge.textContent = totalItems;
        }
    }

    // --- 2. Add to Cart Listener (Must exist) ---
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.productId;
            const name = this.dataset.productName;
            const price = parseFloat(this.dataset.productPrice);
            
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1, image: 'placeholder' });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            
            // Simple visual feedback
            alert(`${name} added to cart!`);
        });
    });

    // Run on load
    updateCartCount();

    // --- 3. Mobile Menu Toggle (Must exist) ---
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.main-nav ul');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }
});

// ===============================================
// CORE CART FUNCTIONS (for public/js/app.js)
// ===============================================

// 1. Updates the cart count badge in the header
window.updateCartCount = function() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    // Calculates total quantity of items
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartBadge = document.querySelector('.cart-badge'); // Assuming your cart icon has a badge with this class
    
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        // Optionally show/hide the badge
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

// 2. Updates the quantity of an item at a specific index
window.updateQuantity = function(index, delta) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart[index]) {
        cart[index].quantity += delta;
        
        // Remove item if quantity drops to 0 or less
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Check if the renderCart function exists (only exists on the cart page)
    if (typeof renderCart === 'function') {
        renderCart(); // Re-render the cart page instantly
    }
    updateCartCount(); // Always update the header badge
}

// 3. Removes an item at a specific index
window.removeFromCart = function(index) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));

    if (typeof renderCart === 'function') {
        renderCart(); // Re-render the cart page instantly
    }
    updateCartCount(); // Always update the header badge
}

// ===============================================
// Initial setup/listeners (also in app.js)
// ===============================================

document.addEventListener('DOMContentLoaded', () => {
    // This is the listener for your static Add to Cart buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            // ... (your existing logic to add the item to cart) ...
            updateCartCount(); // Call the shared function
            alert('Product added to cart!');
        });
    });

    // Run on load to set the initial count for the header badge
    updateCartCount(); 
});




// REVIEW FORM HANDLER
document.getElementById('review-form').addEventListener('submit', function (e) {
    e.preventDefault();

    const name = document.getElementById('review-name').value.trim();
    const comment = document.getElementById('review-comment').value.trim();
    if (!name || !comment) return alert('Please fill in all fields');

    // Create review element
    const reviewItem = document.createElement('div');
    reviewItem.classList.add('review-item');
    reviewItem.innerHTML = `
        <div class="review-header">
            <strong>${name}</strong>
            <span>★★★★★</span>
        </div>
        <p>${comment}</p>
    `;

    // Append new review to list
    const list = document.getElementById('reviews-list');
    list.prepend(reviewItem);

    // Reset form
    this.reset();

    
});


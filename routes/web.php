<?php
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VarietyController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

// Simple test route - works without database
Route::get('/test', function () {
    return '<h1>Laravel is Working! ✅</h1><p>Now you need to create the .env file to make the full website work.</p>';
});

// Frontend Routes
Route::get('/', [ShopController::class, 'index'])->name('home');

// Category Routes
Route::get('/categories', [ShopController::class, 'allCategories'])->name('categories.index');
Route::get('/category/{slug}', [ShopController::class, 'categoryProducts'])->name('category.show');

// Product Routes
Route::get('/product/{id}', [ShopController::class, 'product'])->name('product.show');

// Product & Variety Routes
Route::get('/category/{categorySlug}/product/{productId}', [ShopController::class, 'productVarieties'])->name('product.varieties');
Route::get('/product/variety/{varietyId}', [ShopController::class, 'singleProduct'])->name('product.single');

// Review Routes
Route::post('/product/{productId}/review', [ShopController::class, 'submitReview'])->name('review.store');

// Cart Routes
Route::get('/cart', [ShopController::class, 'cart'])->name('cart.index'); 
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout.index'); 
Route::post('/checkout', [ShopController::class, 'processCheckout'])->name('checkout.process');
Route::post('/cart/add/{id}', [ShopController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [ShopController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [ShopController::class, 'removeFromCart'])->name('cart.remove');

// Contact Routes
Route::get('/contact', [ShopController::class, 'contact'])->name('contact.show'); 
Route::post('/contact', [ShopController::class, 'submitContactForm'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', AdminProductController::class); // Changed to ProductController
    // Route::resource('varieties', VarietyController::class);
});

// Fallback route for storage files if symlink is missing
Route::get('storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    abort(404);
})->where('path', '.*');

Route::get('/search', [ShopController::class, 'search'])->name('search');

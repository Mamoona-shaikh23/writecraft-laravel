<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    /**
     * Get all products
     */
    public function getAllProducts()
    {
        return Product::with('category')->oldest()->get();
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data)
    {
        // Handle Image Upload - Move directly to public/images
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $file = $data['image'];
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/' . $filename;
        }

        // Populate legacy 'category' field from relation
        if (isset($data['category_id']) && !isset($data['category'])) {
            $category = \App\Models\Category::find($data['category_id']);
            if ($category) {
                $data['category'] = $category->slug ?? $category->name;
            }
        }
        
        // Final fallback to prevent SQL error
        if (!isset($data['category'])) {
            $data['category'] = 'Uncategorized'; 
        }

        return Product::create($data);
    }

    /**
     * Update existing product
     */
    public function updateProduct(Product $product, array $data)
    {
        // Handle Image Upload - Move directly to public/images
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Delete old image if it exists in public/images (and isn't a default one)
            if ($product->image && file_exists(public_path($product->image)) && str_starts_with($product->image, 'images/')) {
                 // specific check to avoid deleting default.jpg or similar if shared, but usually safe to delete unique uploads
                 @unlink(public_path($product->image));
            } else if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                 // Try to delete old storage file too if migrating
                 Storage::disk('public')->delete($product->image);
            }

            $file = $data['image'];
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/' . $filename;
        }

        $product->update($data);
        return $product;
    }

    /**
     * Delete product
     */
    public function deleteProduct(Product $product)
    {
        // Delete image
        if ($product->image) {
            if (file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            } else {
                Storage::disk('public')->delete($product->image);
            }
        }

        return $product->delete();
    }
}

<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CategoryService
{
    /**
     * Get all categories (paginated or all)
     */
    public function getAllCategories()
    {
        return Category::withCount('products')->latest()->get();
    }

    /**
     * Create a new category
     */
    public function createCategory(array $data)
    {
        // Generate slug if not provided
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Handle Image Upload
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $data['image']->store('categories', 'public');
        }

        return Category::create($data);
    }

    /**
     * Update existing category
     */
    public function updateCategory(Category $category, array $data)
    {
        // Update slug only if name changes (optional, but good practice)
        if (isset($data['name']) && $category->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Handle Image Upload
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $data['image']->store('categories', 'public');
        }

        $category->update($data);
        return $category;
    }

    /**
     * Delete category
     */
    public function deleteCategory(Category $category)
    {
        // Delete image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        return $category->delete();
    }
}

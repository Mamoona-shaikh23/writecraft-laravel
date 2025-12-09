@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<div class="page-header">
    <h2>Edit Product: {{ $product->name }}</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<div class="admin-form">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Price ($) *</label>
            <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
            @error('price')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Product Image</label>
            <div style="margin-bottom: 1rem;">
                <img id="image-preview" src="{{ $product->image ? asset($product->image) : '#' }}" alt="Preview" style="{{ $product->image ? '' : 'display: none;' }} max-width: 200px; border-radius: 5px; border: 1px solid #ddd;">
            </div>
            <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
            <small style="color: #7f8c8d;">Leave empty to keep current image</small>
            @error('image')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <script>
            function previewImage(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var preview = document.getElementById('image-preview');
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                Active (Show on website)
            </label>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Update Product
        </button>
        
        <button type="button" class="btn btn-danger" onclick="if(confirm('Are you sure you want to delete this product?')) document.getElementById('delete-form').submit();">
            <i class="fas fa-trash"></i> Delete Product
        </button>
    </form>

    <form id="delete-form" action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

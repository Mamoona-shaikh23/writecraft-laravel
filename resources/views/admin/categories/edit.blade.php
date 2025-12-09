@extends('admin.layout')

@section('title', 'Edit Category')

@section('content')
<div class="page-header">
    <h2>Edit Category: {{ $category->name }}</h2>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Back to Categories
    </a>
</div>

<div class="admin-form">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Category Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <small style="color: #e74c3c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Category Image</label>
            <div style="margin-bottom: 1rem;">
                <img id="image-preview" src="{{ $category->image ? asset($category->image) : '#' }}" alt="Preview" style="{{ $category->image ? '' : 'display: none;' }} max-width: 200px; border-radius: 5px; border: 1px solid #ddd;">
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
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                Active (Show on website)
            </label>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Update Category
        </button>
        
        <button type="button" class="btn btn-danger" onclick="if(confirm('Are you sure you want to delete this category?')) document.getElementById('delete-form').submit();">
            <i class="fas fa-trash"></i> Delete Category
        </button>
    </form>

    <form id="delete-form" action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

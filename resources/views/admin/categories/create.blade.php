@extends('layouts.app')

@section('title', 'Add New Category')

@section('content')
<div class="admin-create-container">
    <h2 class="admin-create-h2">Add New Category</h2>
    
    <div class="admin-form-create">
        <div class="admin-form-header">
            <h3>Category Details</h3>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="admin-form-group">
                <label class="admin-label" for="name">Category Name:</label>
                <input type="text" id="name" name="name" class="admin-input" value="{{ old('name') }}" required>
                @error('name')
                    <small class="admin-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label" for="description">Description:</label>
                <textarea id="description" name="description" class="admin-textarea" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <small class="admin-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-group">
                <label class="admin-label" for="image">Category Image:</label>
                <input type="file" id="image" name="image" class="admin-file-input" accept="image/*" onchange="previewImage(this)">
                <img id="image-preview" src="#" alt="Preview" class="admin-image-preview">
                @error('image')
                    <small class="admin-error">{{ $message }}</small>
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

            <div class="admin-form-group">
                <label class="admin-checkbox-label">
                    <input type="checkbox" name="is_active" value="1" class="admin-checkbox" {{ old('is_active', true) ? 'checked' : '' }}>
                    Active (Show on website)
                </label>
            </div>

            <div class="admin-button-group">
                <a href="{{ route('categories.index') }}" class="admin-cancel-btn">Cancel</a>
                <button type="submit" class="admin-save-btn">Save Category</button>
            </div>
        </form>
    </div>
</div>
@endsection

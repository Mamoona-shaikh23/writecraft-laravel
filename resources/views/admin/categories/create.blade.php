@extends('layouts.app')

@section('title', 'Add New Category')

@section('content')
<div class="container" style="padding: 2rem; max-width: 1200px; margin: 0 auto; color: #fff;">
    <h2 style="color: #fff; font-size: 1.8rem; margin-bottom: 0.5rem; font-weight: bold;">Add New Category</h2>
    
    <div class="admin-form" style="background: #2c3e50; padding: 0; box-shadow: 0 4px 6px rgba(0,0,0,0.3); margin-top: 1rem;">
        <div style="padding: 1.5rem; background: #34495e; border-bottom: 1px solid #2c3e50;">
            <h3 style="margin: 0; font-size: 1.1rem; font-weight: normal;">Category Details</h3>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" style="padding: 2rem;">
            @csrf
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #fff; font-weight: 500;">Category Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required 
                    style="width: 100%; padding: 0.8rem; border: 1px solid #bdc3c7; background: #fff; color: #333; border-radius: 4px; font-size: 1rem;">
                @error('name')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="description" style="display: block; margin-bottom: 0.5rem; color: #fff; font-weight: 500;">Description:</label>
                <textarea id="description" name="description" class="form-control" rows="4"
                    style="width: 100%; padding: 0.8rem; border: 1px solid #bdc3c7; background: #fff; color: #333; border-radius: 4px; font-size: 1rem;">{{ old('description') }}</textarea>
                @error('description')
                    <small style="color: #e74c3c;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="image" style="display: block; margin-bottom: 0.5rem; color: #fff; font-weight: 500;">Category Image:</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)"
                    style="width: 100%; padding: 0.8rem; border: 1px solid #bdc3c7; background: #fff; color: #333; border-radius: 4px;">
                <img id="image-preview" src="#" alt="Preview" style="display: none; margin-top: 10px; max-width: 200px; border-radius: 5px; border: 1px solid #fff;">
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

            <div class="form-group" style="margin-bottom: 2rem;">
                <label style="color: #fff; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                    Active (Show on website)
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid #34495e; padding-top: 1.5rem; margin-top: 1rem;">
                <a href="{{ route('categories.index') }}" class="btn" style="padding: 0.8rem 1.5rem; color: #95a5a6; text-decoration: none; font-weight: 600;">Cancel</a>
                <button type="submit" class="btn btn-success" style="padding: 0.8rem 2rem; background: #34495e; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                    Save Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

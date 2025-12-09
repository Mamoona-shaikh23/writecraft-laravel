@extends('layouts.app')
@section('title','Create Product')
@section('content')
<div class="container">
    <h1>Create Product</h1>
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}"></div>
        <div class="form-group"><label>Slug (optional)</label><input type="text" name="slug" class="form-control" value="{{ old('slug') }}"></div>
        <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', '0.00') }}"></div>
        <div class="form-group"><label>Description</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
        <div class="form-group"><label>Image</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection

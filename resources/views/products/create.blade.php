@extends('layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')
@section('page-title', isset($product) ? 'Edit Product' : 'Add Product')
@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header"><h5><i class="fas fa-box"></i> {{ isset($product) ? 'Edit' : 'Add' }} Product</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" enctype="multipart/form-data">
                @csrf @if(isset($product)) @method('PUT') @endif
                @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
                <div class="form-group"><label class="form-label">Product Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required></div>
                <div class="form-group"><label class="form-label">Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Price (Rs) *</label><input type="number" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" step="0.01" min="0" required></div>
                <div class="form-group"><label class="form-label">Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                <div class="form-group"><label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Save Product</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

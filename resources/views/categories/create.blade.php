@extends('layouts.app')

@section('title', isset($category) ? 'Edit Category' : 'Add Category')

@section('page-title', isset($category) ? 'Edit Category' : 'Add Category')
@section('content')

<div style="max-width:500px;"><div class="card"><div class="card-header"><h5><i class="fas fa-tags"></i> {{ isset($category) ? 'Edit' : 'Add' }} Category</h5></div>
<div class="card-body"><form method="POST" action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}">
@csrf @if(isset($category)) @method('PUT') @endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<div class="form-group"><label class="form-label">Category Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required></div>
<div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control" required>
    
<option value="active" {{ old('status', $category->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
<option value="inactive" {{ old('status', $category->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
</select></div>

<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Save</button><a href="{{ route('categories.index') }}" class="btn btn-outline">Cancel</a></div>
</form></div></div></div>
@endsection

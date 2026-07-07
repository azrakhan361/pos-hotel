@extends('layouts.app')
@section('title', isset($table) ? 'Edit Table' : 'Add Table')
@section('page-title', isset($table) ? 'Edit Table' : 'Add Table')
@section('content')
<div style="max-width:500px;"><div class="card"><div class="card-header"><h5><i class="fas fa-chair"></i> {{ isset($table) ? 'Edit' : 'Add' }} Table</h5></div>
<div class="card-body"><form method="POST" action="{{ isset($table) ? route('tables.update', $table) : route('tables.store') }}">
@csrf @if(isset($table)) @method('PUT') @endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<div class="form-group"><label class="form-label">Table Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $table->name ?? '') }}" placeholder="e.g. Table 1, VIP Room" required></div>
<div class="form-group"><label class="form-label">Capacity *</label><input type="number" name="capacity" class="form-control" value="{{ old('capacity', $table->capacity ?? 4) }}" min="1" required></div>
<div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control" required>
<option value="available" {{ old('status', $table->status ?? 'available') === 'available' ? 'selected' : '' }}>Available</option>
<option value="occupied" {{ old('status', $table->status ?? '') === 'occupied' ? 'selected' : '' }}>Occupied</option>
</select></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Save Table</button><a href="{{ route('tables.index') }}" class="btn btn-outline">Cancel</a></div>
</form></div></div></div>
@endsection

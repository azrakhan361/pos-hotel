@extends('layouts.app')
@section('title', isset($staff) ? 'Edit Staff' : 'Add Staff')
@section('page-title', isset($staff) ? 'Edit Staff' : 'Add Staff')
@section('content')
<div style="max-width:550px;"><div class="card"><div class="card-header"><h5><i class="fas fa-user"></i> {{ isset($staff) ? 'Edit' : 'Add' }} Staff</h5></div>
<div class="card-body"><form method="POST" action="{{ isset($staff) ? route('staff.update', $staff) : route('staff.store') }}">
@csrf @if(isset($staff)) @method('PUT') @endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', $staff->name ?? '') }}" required></div>
<div class="form-group"><label class="form-label">Role *</label><input type="text" name="role" class="form-control" value="{{ old('role', $staff->role ?? '') }}" placeholder="e.g. Waiter, Chef, Manager" required></div>
<div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $staff->phone ?? '') }}"></div>
<div class="form-group"><label class="form-label">Salary (Rs)</label><input type="number" name="salary" class="form-control" value="{{ old('salary', $staff->salary ?? '') }}" step="0.01" min="0"></div>
<div class="form-group"><label class="form-label">Joined Date</label><input type="date" name="joined_date" class="form-control" value="{{ old('joined_date', $staff->joined_date ?? '') }}"></div>
<div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control" required>
<option value="active" {{ old('status', $staff->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
<option value="inactive" {{ old('status', $staff->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
</select></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Save</button><a href="{{ route('staff.index') }}" class="btn btn-outline">Cancel</a></div>
</form></div></div></div>
@endsection

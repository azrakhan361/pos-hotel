@extends('layouts.app')
@section('title', isset($expense) ? 'Edit Expense' : 'Add Expense')
@section('page-title', isset($expense) ? 'Edit Expense' : 'Add Expense')
@section('content')
<div style="max-width:550px;"><div class="card"><div class="card-header"><h5><i class="fas fa-money-bill-wave"></i> {{ isset($expense) ? 'Edit' : 'Add' }} Expense</h5></div>
<div class="card-body"><form method="POST" action="{{ isset($expense) ? route('expenses.update', $expense) : route('expenses.store') }}">
@csrf @if(isset($expense)) @method('PUT') @endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $expense->title ?? '') }}" required></div>
<div class="form-group"><label class="form-label">Amount (Rs) *</label><input type="number" name="amount" class="form-control" value="{{ old('amount', $expense->amount ?? '') }}" step="0.01" min="0" required></div>
<div class="form-group"><label class="form-label">Category</label><input type="text" name="category" class="form-control" value="{{ old('category', $expense->category ?? '') }}" placeholder="e.g. Food, Salary, Utilities"></div>
<div class="form-group"><label class="form-label">Date *</label><input type="date" name="date" class="form-control" value="{{ old('date', $expense->date ?? date('Y-m-d')) }}" required></div>
<div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $expense->description ?? '') }}</textarea></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Save</button><a href="{{ route('expenses.index') }}" class="btn btn-outline">Cancel</a></div>
</form></div></div></div>
@endsection

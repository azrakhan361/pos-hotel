@extends('layouts.app')
@section('title','Tables / KOT')
@section('page-title','Tables / KOT')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div><h2 style="font-size:22px;font-weight:800;">Tables / KOT</h2><p style="color:#888;font-size:14px;">Manage hotel dining tables</p></div>
    <a href="{{ route('tables.create') }}" class="btn btn-dark"><i class="fas fa-plus"></i> Add Table</a>
</div>
<div class="grid-3" style="margin-bottom:24px;">
    @foreach($tables as $table)
    <div class="card" style="padding:20px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h3 style="font-size:18px;font-weight:800;">{{ $table->name }}</h3>
            <span class="badge {{ $table->status === 'available' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($table->status) }}</span>
        </div>
        <p style="color:#888;font-size:13px;margin-bottom:16px;"><i class="fas fa-users"></i> Capacity: {{ $table->capacity }} persons</p>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('tables.edit', $table) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
            <form method="POST" action="{{ route('tables.destroy', $table) }}" onsubmit="return confirm('Delete table?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
        </div>
    </div>
    @endforeach
    @if($tables->isEmpty())<div class="empty-state"><i class="fas fa-chair"></i><p>No tables yet. <a href="{{ route('tables.create') }}">Add first table</a></p></div>@endif
</div>
<div style="padding-top:8px;">{{ $tables->links() }}</div>
@endsection

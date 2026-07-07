@extends('layouts.app')
@section('title','Categories')
@section('page-title','Categories')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div><h2 style="font-size:22px;font-weight:800;">Categories</h2><p style="color:#888;font-size:14px;">Manage menu categories</p></div>
    <a href="{{ route('categories.create') }}" class="btn btn-dark"><i class="fas fa-plus"></i> Add Category</a>
</div>
<div class="card"><div class="card-body" style="padding:0;">
    @if($categories->count())
    <table class="table"><thead><tr><th>#</th><th>Name</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @foreach($categories as $i => $cat)
        <tr><td>{{ $categories->firstItem() + $i }}</td><td><strong>{{ $cat->name }}</strong></td><td><span class="badge badge-dark">{{ $cat->products_count }}</span></td>
        <td><span class="badge {{ $cat->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($cat->status) }}</span></td>
        <td><a href="{{ route('categories.edit', $cat) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
        <form method="POST" action="{{ route('categories.destroy', $cat) }}" style="display:inline;" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form></td></tr>
        @endforeach
    </tbody></table>
    <div style="padding:16px;">{{ $categories->links() }}</div>
    @else<div class="empty-state"><i class="fas fa-tags"></i><p>No categories yet. <a href="{{ route('categories.create') }}">Add first category</a></p></div>@endif
</div></div>
@endsection

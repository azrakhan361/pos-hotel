@extends('layouts.app')
@section('title','Products')
@section('page-title','Products')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div><h2 style="font-size:22px;font-weight:800;">Products</h2><p style="color:#888;font-size:14px;">Manage menu items</p></div>
    <a href="{{ route('products.create') }}" class="btn btn-dark"><i class="fas fa-plus"></i> Add Product</a>
</div>
<div class="card">
    <div class="card-body" style="padding:0;">
        @if($products->count())
        <table class="table">
            <thead><tr><th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($products as $i => $p)
                <tr>
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td><strong>{{ $p->name }}</strong></td>
                    <td><span class="badge badge-gray">{{ $p->category->name ?? 'N/A' }}</span></td>
                    <td><strong>Rs {{ number_format($p->price) }}</strong></td>
                    <td><span class="badge {{ $p->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('products.edit', $p) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $p) }}" style="display:inline;" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px;">{{ $products->links() }}</div>
        @else
        <div class="empty-state"><i class="fas fa-box-open"></i><p>No products yet. <a href="{{ route('products.create') }}">Add your first product</a></p></div>
        @endif
    </div>
</div>
@endsection

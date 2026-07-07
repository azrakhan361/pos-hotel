@extends('layouts.app')
@section('title','Expenses')
@section('page-title','Expenses')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div><h2 style="font-size:22px;font-weight:800;">Expenses</h2><p style="color:#888;font-size:14px;">Track all hotel expenses</p></div>
    <a href="{{ route('expenses.create') }}" class="btn btn-dark"><i class="fas fa-plus"></i> Add Expense</a>
</div>
<div class="stat-card" style="margin-bottom:20px;flex-direction:row;align-items:center;justify-content:space-between;">
    <div><div class="stat-label">Total Expenses</div><div class="stat-value">Rs {{ number_format($totalExpenses) }}</div></div>
    <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
</div>
<div class="card"><div class="card-body" style="padding:0;">
    @if($expenses->count())
    <table class="table"><thead><tr><th>#</th><th>Title</th><th>Category</th><th>Amount</th><th>Date</th><th>Actions</th></tr></thead><tbody>
        @foreach($expenses as $i => $exp)
        <tr><td>{{ $expenses->firstItem() + $i }}</td><td><strong>{{ $exp->title }}</strong><br><small style="color:#888;">{{ $exp->description }}</small></td>
        <td><span class="badge badge-gray">{{ $exp->category ?: 'General' }}</span></td>
        <td><strong>Rs {{ number_format($exp->amount) }}</strong></td>
        <td style="color:#888;font-size:13px;">{{ $exp->date }}</td>
        <td><a href="{{ route('expenses.edit', $exp) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
        <form method="POST" action="{{ route('expenses.destroy', $exp) }}" style="display:inline;" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form></td></tr>
        @endforeach
    </tbody></table>
    <div style="padding:16px;">{{ $expenses->links() }}</div>
    @else<div class="empty-state"><i class="fas fa-money-bill"></i><p>No expenses recorded yet.</p></div>@endif
</div></div>
@endsection

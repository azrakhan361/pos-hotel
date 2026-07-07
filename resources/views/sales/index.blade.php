@extends('layouts.app')
@section('title', 'Sales Reports')
@section('page-title', 'Sales Reports')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div>
        <h2 style="font-size:22px;font-weight:800;">Sales Reports</h2>
        <p style="color:#888;font-size:14px;">View and filter all sales transactions</p>
    </div>
</div>
<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" action="{{ route('sales.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div>
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" style="width:auto;">
            </div>
            <div>
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" style="width:auto;">
            </div>
            <button type="submit" class="btn btn-dark"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('sales.index') }}" class="btn btn-outline"><i class="fas fa-times"></i> Clear</a>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-list"></i> All Sales ({{ $orders->total() }} records)</h5>
        <span style="font-size:14px;font-weight:700;">Total: Rs {{ number_format($orders->sum('total')) }}</span>
    </div>
    <div class="card-body" style="padding:0;">
        @if($orders->count())
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Table</th>
                    <th>Items</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td><strong>{{ $order->invoice_no }}</strong></td>
                    <td>{{ $order->table ? $order->table->name : 'Takeaway' }}</td>
                    <td>{{ $order->items->count() }}</td>
                    <td>Rs {{ number_format($order->subtotal) }}</td>
                    <td>Rs {{ number_format($order->discount) }}</td>
                    <td><strong>Rs {{ number_format($order->total) }}</strong></td>
                    <td><span class="badge badge-dark">{{ ucfirst($order->payment_method) }}</span></td>
                    <td style="font-size:12px;color:#888;">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('pos.receipt', $order->id) }}" target="_blank" class="btn btn-dark btn-sm"><i class="fas fa-print"></i> Receipt</a>
                        <a href="{{ route('pos.kot', $order->id) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-utensils"></i> KOT</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px;">{{ $orders->links() }}</div>
        @else
        <div class="empty-state"><i class="fas fa-receipt"></i><p>No sales found for selected period.</p></div>
        @endif
    </div>
</div>
@endsection

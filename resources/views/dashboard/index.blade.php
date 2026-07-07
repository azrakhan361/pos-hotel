@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div style="margin-bottom:24px;">
    <h2 style="font-size:24px;font-weight:800;color:#000;">Dashboard Overview</h2>
    <p style="color:#888;font-size:14px;margin-top:4px;">Royal Grand Hotel POS - Real-time statistics</p>
</div>

<!-- Stats Cards -->
<div class="grid-4" style="margin-bottom:28px;">
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Today Sales</div>
                <div class="stat-value">Rs {{ number_format($todaySales) }}</div>
            </div>
            <div class="stat-icon"><i class="fas fa-coins"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Monthly Sales</div>
                <div class="stat-value">Rs {{ number_format($monthlySales) }}</div>
            </div>
            <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Today Orders</div>
                <div class="stat-value">{{ $todayOrders }}</div>
            </div>
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
        </div>
    </div>
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Monthly Expenses</div>
                <div class="stat-value">Rs {{ number_format($monthlyExpenses) }}</div>
            </div>
            <div class="stat-icon"><i class="fas fa-wallet"></i></div>
        </div>
    </div>
</div>

<!-- Welcome Banner -->
<div style="background:#000;border-radius:14px;padding:28px 32px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h3 style="color:#fff;font-size:20px;font-weight:700;margin-bottom:6px;">Welcome to Royal Grand Hotel POS</h3>
        <p style="color:#888;font-size:14px;">Manage rooms, orders, KOT, sales and reports in one system.</p>
    </div>
    <a href="{{ route('pos.index') }}" class="btn" style="background:#c9a227;color:#000;font-weight:700;padding:12px 24px;font-size:14px;border-radius:10px;text-decoration:none;white-space:nowrap;">
        <i class="fas fa-cash-register"></i> Open POS
    </a>
</div>

<!-- Recent Sales -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-clock" style="margin-right:8px;"></i>Recent Sales</h5>
        <a href="{{ route('sales.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="card-body" style="padding:0;">
        @if($recentSales->count())
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Table</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentSales as $order)
                <tr>
                    <td><strong>{{ $order->invoice_no }}</strong></td>
                    <td>{{ $order->table ? $order->table->name : 'Takeaway' }}</td>
                    <td>{{ $order->items->count() }} items</td>
                    <td><strong>Rs {{ number_format($order->total) }}</strong></td>
                    <td style="color:#888;font-size:13px;">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('pos.receipt', $order->id) }}" target="_blank" class="btn btn-dark btn-sm"><i class="fas fa-print"></i> Receipt</a>
                        <a href="{{ route('pos.kot', $order->id) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-utensils"></i> KOT</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <p>No sales yet today. <a href="{{ route('pos.index') }}">Create first order</a></p>
        </div>
        @endif
    </div>
</div>
@endsection

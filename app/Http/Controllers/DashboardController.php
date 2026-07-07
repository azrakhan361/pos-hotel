<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Expense;
use Carbon\Carbon;

class DashboardController extends Controller {
    public function index() {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $todaySales = Order::whereDate('created_at', $today)->sum('total');
        $monthlySales = Order::whereBetween('created_at', [$monthStart, Carbon::now()])->sum('total');
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $monthlyExpenses = Expense::whereBetween('date', [$monthStart->format('Y-m-d'), Carbon::today()->format('Y-m-d')])->sum('amount');
        $recentSales = Order::with(['table', 'items'])->latest()->take(10)->get();

        return view('dashboard.index', compact(
            'todaySales', 'monthlySales', 'todayOrders', 'monthlyExpenses', 'recentSales'
        ));
    }
}

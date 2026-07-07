<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalesController extends Controller {
    public function index(Request $request) {
        $query = Order::with(['table', 'items']);
        if ($request->date_from) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->date_to) $query->whereDate('created_at', '<=', $request->date_to);
        $orders = $query->latest()->paginate(15);
        $totalSales = $query->sum('total');
        return view('sales.index', compact('orders', 'totalSales'));
    }
}

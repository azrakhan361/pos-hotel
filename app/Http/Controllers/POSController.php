<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use App\Models\HotelTable;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class POSController extends Controller {
    public function index() {
        $categories = Category::where('status', 'active')->with(['products' => function($q) {
            $q->where('status', 'active');
        }])->get();
        $tables = HotelTable::where('status', 'available')->orWhere('status', 'occupied')->get();
        return view('pos.index', compact('categories', 'tables'));
    }

    public function store(Request $request) {
        $request->validate([
            'items' => 'required|array|min:1',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $invoiceNo = 'INV-' . Carbon::now()->format('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }
            $discount = $request->discount ?? 0;
            $total = $subtotal - $discount;
            $paidAmount = $request->paid_amount;
            $changeAmount = max(0, $paidAmount - $total);

            $order = Order::create([
                'invoice_no' => $invoiceNo,
                'table_id' => $request->table_id ?: null,
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $request->payment_method ?? 'cash',
                'note' => $request->note,
                'status' => 'completed',
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'] ?? null,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            if ($request->table_id) {
                HotelTable::where('id', $request->table_id)->update(['status' => 'available']);
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id, 'invoice_no' => $invoiceNo]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function receipt($id) {
        $order = Order::with(['items', 'table'])->findOrFail($id);
        return view('pos.receipt', compact('order'));
    }

    public function kot($id) {
        $order = Order::with(['items', 'table'])->findOrFail($id);
        return view('pos.kot', compact('order'));
    }
}

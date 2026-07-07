<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = [
        'invoice_no', 'table_id', 'user_id', 'subtotal', 'discount',
        'tax', 'total', 'paid_amount', 'change_amount', 'payment_method', 'note', 'status'
    ];
    public function table() {
        return $this->belongsTo(HotelTable::class, 'table_id');
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function items() {
        return $this->hasMany(OrderItem::class);
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HotelTable extends Model {
    protected $table = 'hotel_tables';
    protected $fillable = ['name', 'capacity', 'status'];
    public function orders() {
        return $this->hasMany(Order::class, 'table_id');
    }
}

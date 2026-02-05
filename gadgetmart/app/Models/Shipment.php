<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'tracking_number',
        'barcode',
        'courier_id',
        'status',
        'picked_at',
        'delivered_at',
    ];

    protected $casts = [
        'picked_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class);
    }

    public function shipmentHistories()
    {
        return $this->hasMany(ShipmentHistory::class);
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'address',
        'province_id',
        'city_id',
        'district_id',
        'latitude',
        'longitude',
    ];

    public function logisticStaffs()
    {
        return $this->hasMany(LogisticStaff::class);
    }

    public function shipmentHistories()
    {
        return $this->hasMany(ShipmentHistory::class);
    }
}

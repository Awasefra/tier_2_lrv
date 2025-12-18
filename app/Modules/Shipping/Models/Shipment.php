<?php

namespace App\Modules\Shipping\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'tr_shipments';

    protected $fillable = [
        'shipment_number', // SHIP-20251218-0001 (optional)
        'item_id',
        'quantity',
        'destination',     // alamat / customer / branch
        'courier_name',    // optional
        'tracking_number', // optional
        'status',          // created | picked_up | delivered | failed
        'note',
    ];

    protected $casts = [
        'item_id' => 'integer',
        'quantity' => 'integer',
    ];
}

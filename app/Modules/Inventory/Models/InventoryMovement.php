<?php

namespace App\Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $table = 'tr_inventory_movements';

    protected $fillable = [
        'type',       // inbound | reserve | outbound | release
        'item_id',
        'qty',
        'reference',  // contoh: SHIP-123
        'note',
    ];

    protected $casts = [
        'item_id' => 'integer',
        'qty' => 'integer',
    ];
}

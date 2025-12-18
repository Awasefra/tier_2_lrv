<?php

namespace App\Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $table = 'mt_inventory_items';

    protected $fillable = [
        'name',
        'sku',
        'type',        // modem | splitter | cable | etc
        'stock',       // stok tersedia (fisik)
        'reserved',    // stok terkunci untuk pengiriman/assign
        'warehouse_id' // optional (kalau multi gudang)
    ];

    protected $casts = [
        'stock' => 'integer',
        'reserved' => 'integer',
        'warehouse_id' => 'integer',
    ];
}

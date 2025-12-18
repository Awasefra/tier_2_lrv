<?php

namespace App\Modules\Inventory\Services;

use Illuminate\Support\Facades\DB;
use App\Exceptions\BusinessException;
use App\Services\Base\BaseCrudService;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Inventory\Models\InventoryItem;
use App\Modules\Inventory\Models\InventoryMovement;

class InventoryService extends BaseCrudService
{
    protected function model(): Model
    {
        return new InventoryItem();
    }
    /**
     * Reserve = kunci stok, tidak mengurangi stock fisik.
     */
    public function reserve(int $itemId, int $qty, string $ref, ?string $note = null): void
    {
        DB::transaction(function () use ($itemId, $qty, $ref, $note) {
            $item = InventoryItem::lockForUpdate()->findOrFail($itemId);

            $available = $item->stock - $item->reserved;
            if ($available < $qty) {
                throw new BusinessException("Stock not enough. Available: {$available}");
            }

            $item->increment('reserved', $qty);

            InventoryMovement::create([
                'type' => 'reserve',
                'item_id' => $itemId,
                'qty' => $qty,
                'reference' => $ref,
                'note' => $note,
            ]);
        });
    }

    /**
     * Release = batal reserve (shipment fail/cancel).
     */
    public function release(int $itemId, int $qty, string $ref, ?string $note = null): void
    {
        DB::transaction(function () use ($itemId, $qty, $ref, $note) {
            $item = InventoryItem::lockForUpdate()->findOrFail($itemId);

            if ($item->reserved < $qty) {
                throw new BusinessException('Reserved quantity is insufficient to release');
            }

            $item->decrement('reserved', $qty);

            InventoryMovement::create([
                'type' => 'release',
                'item_id' => $itemId,
                'qty' => $qty,
                'reference' => $ref,
                'note' => $note,
            ]);
        });
    }

    /**
     * Outbound = stok fisik berkurang (barang benar-benar keluar).
     * Biasanya dipanggil saat shipment DELIVERED / handover.
     */
    public function outbound(int $itemId, int $qty, string $ref, ?string $note = null): void
    {
        DB::transaction(function () use ($itemId, $qty, $ref, $note) {
            $item = InventoryItem::lockForUpdate()->findOrFail($itemId);

            if ($item->reserved < $qty) {
                throw new BusinessException('Reserved quantity is insufficient for outbound');
            }
            if ($item->stock < $qty) {
                throw new BusinessException('Stock is insufficient for outbound');
            }

            $item->decrement('stock', $qty);
            $item->decrement('reserved', $qty);

            InventoryMovement::create([
                'type' => 'outbound',
                'item_id' => $itemId,
                'qty' => $qty,
                'reference' => $ref,
                'note' => $note,
            ]);
        });
    }

    /**
     * Inbound = barang masuk menambah stok.
     */
    public function inbound(int $itemId, int $qty, string $ref, ?string $note = null): void
    {
        DB::transaction(function () use ($itemId, $qty, $ref, $note) {
            $item = InventoryItem::lockForUpdate()->findOrFail($itemId);
            $item->increment('stock', $qty);

            InventoryMovement::create([
                'type' => 'inbound',
                'item_id' => $itemId,
                'qty' => $qty,
                'reference' => $ref,
                'note' => $note,
            ]);
        });
    }
}

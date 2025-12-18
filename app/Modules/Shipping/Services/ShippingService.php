<?php

namespace App\Modules\Shipping\Services;

use App\Exceptions\BusinessException;
use App\Modules\Shipping\Models\Shipment;
use App\Modules\Inventory\Services\InventoryService;
use Illuminate\Support\Facades\DB;

class ShippingService
{
    public function create(array $data): Shipment
    {
        return DB::transaction(function () use ($data) {
            $shipment = Shipment::create([
                'shipment_number' => $data['shipment_number'] ?? null,
                'item_id' => $data['item_id'],
                'quantity' => $data['quantity'],
                'destination' => $data['destination'],
                'courier_name' => $data['courier_name'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'status' => 'created',
                'note' => $data['note'] ?? null,
            ]);

            app(InventoryService::class)->reserve(
                $shipment->item_id,
                $shipment->quantity,
                'SHIP-'.$shipment->id,
                'Reserve for shipment'
            );

            return $shipment;
        });
    }

    public function pickup(Shipment $shipment): Shipment
    {
        if ($shipment->status !== 'created') {
            throw new BusinessException('Shipment cannot be picked up from current status');
        }

        $shipment->update(['status' => 'picked_up']);
        return $shipment;
    }

    public function deliver(Shipment $shipment): Shipment
    {
        if (!in_array($shipment->status, ['created', 'picked_up'], true)) {
            throw new BusinessException('Shipment cannot be delivered from current status');
        }

        return DB::transaction(function () use ($shipment) {
            $shipment->update(['status' => 'delivered']);

            // stok fisik benar-benar berkurang di sini
            app(InventoryService::class)->outbound(
                $shipment->item_id,
                $shipment->quantity,
                'SHIP-'.$shipment->id,
                'Delivered shipment'
            );

            return $shipment;
        });
    }

    public function fail(Shipment $shipment, ?string $reason = null): Shipment
    {
        if ($shipment->status === 'delivered') {
            throw new BusinessException('Delivered shipment cannot be failed');
        }

        return DB::transaction(function () use ($shipment, $reason) {
            $shipment->update([
                'status' => 'failed',
                'note' => $reason ?? $shipment->note,
            ]);

            // kembalikan reserve (stok fisik tidak berubah)
            app(InventoryService::class)->release(
                $shipment->item_id,
                $shipment->quantity,
                'SHIP-'.$shipment->id,
                'Shipment failed - release reserve'
            );

            return $shipment;
        });
    }
}

<?php

namespace App\Modules\Shipping\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Modules\Shipping\Models\Shipment;
use App\Modules\Shipping\Services\ShippingService;
use App\Modules\Shipping\Requests\ShipmentCreateRequest;

class ShipmentController extends Controller
{
    use ApiResponse;

    public function __construct(private ShippingService $service) {}

    // GET /shipments?status=created
    public function index(Request $request)
    {
        $q = Shipment::query();

        if ($status = $request->get('status')) {
            $q->where('status', $status);
        }

        $perPage = (int) ($request->get('per_page', 10));
        $perPage = max(1, min($perPage, 100));

        $paginator = $q->orderByDesc('id')->paginate($perPage);

        return $this->paginate($paginator, $paginator->items(), 'Shipment list');
    }

    // POST /shipments
    public function store(ShipmentCreateRequest $request)
    {
        $shipment = $this->service->create($request->validated());
        return $this->success($shipment, 'Shipment created', 201);
    }

    // POST /shipments/{shipment}/pickup
    public function pickup(Shipment $shipment)
    {
        $shipment = $this->service->pickup($shipment);
        return $this->success($shipment, 'Shipment picked up');
    }

    // POST /shipments/{shipment}/deliver
    public function deliver(Shipment $shipment)
    {
        $shipment = $this->service->deliver($shipment);
        return $this->success($shipment, 'Shipment delivered');
    }

    // POST /shipments/{shipment}/fail
    public function fail(Shipment $shipment, Request $request)
    {
        $shipment = $this->service->fail($shipment, $request->get('reason'));
        return $this->success($shipment, 'Shipment failed');
    }
}

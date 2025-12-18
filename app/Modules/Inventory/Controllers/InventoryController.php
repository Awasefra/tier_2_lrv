<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use App\Modules\Inventory\Models\InventoryItem;
use App\Modules\Inventory\Requests\InventoryStoreRequest;
use App\Modules\Inventory\Services\InventoryService;
use App\Modules\Inventory\Resources\InventoryResource;

class InventoryController extends BaseApiController
{

    public function __construct(
        protected InventoryService $service
    ) {}

    public function index()
    {
        $paginator = $this->service->paginate(10);

        return $this->paginate(
            $paginator,
            InventoryResource::collection($paginator->items()),
            'Data list'
        );
    }

    public function store(InventoryStoreRequest $request)
    {
        $data = $this->service->create($request->validated());

        return $this->success(
            new InventoryResource($data),
            'Data created',
            201
        );
    }

    public function show(InventoryItem $data)
    {
        return $this->success(
            new InventoryResource($this->service->find($data))
        );
    }

    public function update(InventoryStoreRequest $request, InventoryItem $data)
    {
        $data = $this->service->update(
            $data,
            $request->validated()
        );

        return $this->success(
            new InventoryResource($data),
            'Data updated'
        );
    }

    public function destroy(InventoryItem $data)
    {
        $this->service->delete($data);

        return $this->success(null, 'Data deleted');
    }
}

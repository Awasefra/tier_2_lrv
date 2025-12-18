<?php

namespace App\Modules\Shipping\Requests;

use App\Http\Requests\BaseApiRequest;

class ShipmentCreateRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'destination' => ['required', 'string', 'max:255'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}

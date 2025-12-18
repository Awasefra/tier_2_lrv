<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Validation\Validator;
use App\Http\Requests\BaseApiRequest;

class InventoryStoreRequest extends BaseApiRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['nullable', 'string', 'max:30'],
            'type' => ['required', 'string', 'max:30'],
            'stock' => ['nullable', 'integer'],
            'warehouse_id' => ['nullable', 'integer'],
        ];
    }

}

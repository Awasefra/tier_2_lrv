<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    protected function success($data = null, string $message = 'OK', int $httpCode = 200)
    {
        return response()->json([
            'meta' => [
                'success' => true,
                'message' => $message,
            ],
            'data' => $data,
        ], $httpCode);
    }

    protected function paginate(LengthAwarePaginator $paginator, $items, string $message = 'OK', int $httpCode = 200)
    {
        return response()->json([
            'meta' => [
                'success' => true,
                'message' => $message,
                'pagination' => [
                    'total'        => $paginator->total(),
                    'count'        => $paginator->count(),
                    'per_page'     => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                    'last_page'    => $paginator->lastPage(),
                ],
            ],
            'data' => $items,
        ], $httpCode);
    }
}

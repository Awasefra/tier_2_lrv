<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Shipping\Controllers\ShipmentController;

Route::get('/shipments', [ShipmentController::class, 'index']);
Route::post('/shipments', [ShipmentController::class, 'store']);
Route::post('/shipments/{shipment}/pickup', [ShipmentController::class, 'pickup']);
Route::post('/shipments/{shipment}/deliver', [ShipmentController::class, 'deliver']);
Route::post('/shipments/{shipment}/fail', [ShipmentController::class, 'fail']);

<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    require app_path('Modules/Inventory/routes.php');
    require app_path('Modules/Shipping/routes.php');
});

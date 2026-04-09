<?php

use App\Http\Controllers\Api\LotController;
use App\Http\Controllers\Api\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('lots', LotController::class);
Route::get('lots/{lot}/vendors', [LotController::class, 'vendors']);

Route::apiResource('vendors', VendorController::class);
Route::post('vendors/import', [VendorController::class, 'import']);
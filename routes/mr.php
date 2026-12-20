<?php

use App\Http\Controllers\Api\MaterialPurchaseRequestController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mr', MaterialPurchaseRequestController::class)
    ->only(['index', 'store', 'show'])
    ->middleware('auth:sanctum');

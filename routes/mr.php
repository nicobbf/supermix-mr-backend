<?php

use App\Http\Controllers\Api\MaterialPurchaseRequestController;
use App\Http\Controllers\Api\MaterialPurchaseRequestersController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mr', MaterialPurchaseRequestController::class)
    ->only(['index', 'store', 'show', 'update'])
    ->middleware('auth:sanctum');

Route::get('mr-requesters', MaterialPurchaseRequestersController::class);

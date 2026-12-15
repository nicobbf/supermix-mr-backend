<?php

use App\Http\Controllers\Api\MaterialPurchaseRequestController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mr', MaterialPurchaseRequestController::class)->middleware('auth');

<?php

use App\Http\Controllers\Api\V1\RestockRequestController;
use Illuminate\Support\Facades\Route;

// apiResource creates the standard REST routes; only() keeps just the ones we need now.
Route::apiResource('restock-requests', RestockRequestController::class)->only(['index', 'store']);

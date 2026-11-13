<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestockRequestController;
use App\Models\RestockRequest;

// TEMPORARY: ibalik sa controller sa susunod na step
// Route::get('/restock-requests', [RestockRequestController::class, 'index']);
Route::get('/restock-requests', function () {
    return RestockRequest::all();
});

Route::post('/restock-requests', [RestockRequestController::class, 'store']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

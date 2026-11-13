<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestockRequestController;

Route::get('/restock-requests', [RestockRequestController::class, 'index']);
Route::post('/restock-requests', [RestockRequestController::class, 'store']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

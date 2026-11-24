<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RestockRequestController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserRestockRequestsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// JWT Authentication Routes (Version 1)
Route::group(['prefix' => 'v1'], function ($router) {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('me', [AuthController::class, 'me']);

        // Restock Requests CRUD Routes
        Route::apiResource('restock-requests', RestockRequestController::class);

        // Authors Read-Only Routes (Index & Show)
        Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

        // Restock Requests of one user: /api/v1/users/{user}/restock-requests
        Route::apiResource('users.restock-requests', UserRestockRequestsController::class)
            ->only(['index', 'store', 'destroy'])
            ->scoped();

        Route::put('users/{user}/restock-requests/{restockRequest}', [UserRestockRequestsController::class, 'replace'])
            ->scopeBindings();

        Route::patch('users/{user}/restock-requests/{restockRequest}', [UserRestockRequestsController::class, 'update'])
            ->scopeBindings();

        Route::put('restock-requests/{restockRequest}', [RestockRequestController::class, 'replace']);

        Route::patch('restock-requests/{restockRequest}', [RestockRequestController::class, 'update']);
    });
});

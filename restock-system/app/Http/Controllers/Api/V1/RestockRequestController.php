<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\RestockRequest;
use Illuminate\Http\Request;

class RestockRequestController extends Controller
{
    /**
     * GET /api/v1/restock-requests
     * Returns every restock request.
     */
    public function index()
    {
        return RestockRequest::all();
    }

    /**
     * POST /api/v1/restock-requests
     * Store a newly created restock request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|string',
        ]);

        return RestockRequest::create($validated);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\RestockRequest;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class RestockRequestController extends Controller
{
    use ApiResponses;

    public function index()
    {
        $requests = RestockRequest::with('product')->get();
        return $this->ok('Restock requests retrieved successfully', $requests);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $restock = RestockRequest::create([
            'product_id' => $validated['product_id'],
            'quantity'   => $validated['quantity'],
            'status'     => 'pending',
        ]);

        return $this->success('Restock request created successfully', $restock, 201);
    }
}

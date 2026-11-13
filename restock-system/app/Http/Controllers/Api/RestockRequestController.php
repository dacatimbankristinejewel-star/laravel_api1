<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestockRequest;
use Illuminate\Http\Request;

class RestockRequestController extends Controller
{
    public function index()
    {
        return response()->json(RestockRequest::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $restockRequest = RestockRequest::create([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'user_id' => auth()->id() ?? 1,
        ]);

        return response()->json([
            'message' => 'Restock request created successfully',
            'data' => $restockRequest
        ], 201);
    }

    public function show($id)
    {
        $restockRequest = RestockRequest::findOrFail($id);
        return response()->json($restockRequest, 200);
    }

    public function update(Request $request, $id)
    {
        $restockRequest = RestockRequest::findOrFail($id);
        $restockRequest->update($request->all());

        return response()->json([
            'message' => 'Restock request updated successfully',
            'data' => $restockRequest
        ], 200);
    }

    public function destroy($id)
    {
        $restockRequest = RestockRequest::findOrFail($id);
        $restockRequest->delete();

        return response()->json([
            'message' => 'Restock request deleted successfully'
        ], 200);
    }
}

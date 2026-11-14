<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestockRequest;
use App\Http\Resources\V1\RestockRequestResource;
use Illuminate\Http\Request;

class RestockRequestController extends Controller
{
    public function index()
    {
        return RestockRequestResource::collection(RestockRequest::paginate());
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

        return new RestockRequestResource($restockRequest);
    }

    public function show(RestockRequest $restockRequest)
    {
        return new RestockRequestResource($restockRequest);
    }

    public function update(Request $request, RestockRequest $restockRequest)
    {
        $restockRequest->update($request->all());

        return new RestockRequestResource($restockRequest);
    }

    public function destroy(RestockRequest $restockRequest)
    {
        $restockRequest->delete();

        return response()->json([
            'message' => 'Restock request deleted successfully'
        ], 200);
    }
}

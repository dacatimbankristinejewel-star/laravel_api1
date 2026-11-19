<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\APIController;
use App\Models\RestockRequest;
use App\Http\Resources\V1\RestockRequestResource;
use Illuminate\Http\Request;

class RestockRequestController extends APIController
{
    public function index()
    {
        if ($this->include('user')) {
            return RestockRequestResource::collection(RestockRequest::with('user')->paginate());
        }

        return RestockRequestResource::collection(RestockRequest::paginate());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'reason' => 'sometimes|string',
            'status' => 'sometimes|string',
        ]);

        $restockRequest = RestockRequest::create([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
            'status' => $request->status ?? 'pending',
            'user_id' => auth()->id() ?? 1,
        ]);

        return new RestockRequestResource($restockRequest);
    }

    public function show(RestockRequest $restockRequest)
    {
        if ($this->include('user')) {
            return new RestockRequestResource($restockRequest->load('user'));
        }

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

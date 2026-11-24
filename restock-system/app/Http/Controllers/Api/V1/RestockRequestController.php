<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\APIController;
use App\Http\Filters\V1\RestockRequestFilter;
use App\Http\Requests\Api\V1\ReplaceRestockRequest;
use App\Http\Requests\Api\V1\StoreRestockRequest;
use App\Http\Requests\Api\V1\UpdateRestockRequest;
use App\Http\Resources\V1\RestockRequestResource;
use App\Models\RestockRequest;
use Illuminate\Http\Request;

class RestockRequestController extends APIController
{
    public function index(RestockRequestFilter $filters)
    {
        return RestockRequestResource::collection(
            RestockRequest::filter($filters)->paginate()
        );
    }

    public function store(StoreRestockRequest $request)
    {
        if ($this->isAble('store', RestockRequest::class)) {
            return new RestockRequestResource(
                RestockRequest::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    public function show(RestockRequest $restockRequest)
    {
        if ($this->include('user')) {
            return new RestockRequestResource($restockRequest->load('user'));
        }

        return new RestockRequestResource($restockRequest);
    }

    public function update(UpdateRestockRequest $request, RestockRequest $restockRequest)
    {
        if ($this->isAble('update', $restockRequest)) {
            $restockRequest->update($request->mappedAttributes());

            return new RestockRequestResource($restockRequest);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    public function replace(ReplaceRestockRequest $request, RestockRequest $restockRequest)
    {
        if ($this->isAble('replace', $restockRequest)) {
            $restockRequest->update($request->mappedAttributes());

            return new RestockRequestResource($restockRequest);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    public function destroy(RestockRequest $restockRequest)
    {
        if ($this->isAble('delete', $restockRequest)) {
            $restockRequest->delete();

            return $this->ok('Restock request successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}

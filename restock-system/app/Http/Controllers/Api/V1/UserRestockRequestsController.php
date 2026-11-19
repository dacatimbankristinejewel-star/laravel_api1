<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\APIController;
use App\Http\Filters\V1\RestockRequestFilter;
use App\Http\Resources\V1\RestockRequestResource;
use App\Models\RestockRequest;
use App\Models\User;

class UserRestockRequestsController extends APIController
{
    public function index(User $user, RestockRequestFilter $filters)
    {
        return RestockRequestResource::collection(
            RestockRequest::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }
}

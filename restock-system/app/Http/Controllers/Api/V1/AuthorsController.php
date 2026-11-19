<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends APIController
{
    /**
     * Read-only view of the users who have written restock requests (the authors).
     */
    public function index()
    {
        // Kung may kasamang ?include=restock-requests sa URL
        if ($this->include('restock-requests')) {
            return UserResource::collection(User::has('restockRequests')->with('restockRequests')->paginate());
        }

        return UserResource::collection(User::has('restockRequests')->paginate());
    }

    public function show(User $author)
    {
        // Kung may kasamang ?include=restock-requests sa single author endpoint
        if ($this->include('restock-requests')) {
            return new UserResource($author->load('restockRequests'));
        }

        return new UserResource($author);
    }
}

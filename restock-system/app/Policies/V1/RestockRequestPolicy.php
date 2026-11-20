<?php

namespace App\Policies\V1;

use App\Models\RestockRequest;
use App\Models\User;

class RestockRequestPolicy
{
    /**
     * May this user update this restock request? Only its owner may (for now).
     */
    public function update(User $user, RestockRequest $restockRequest): bool
    {
        return $user->id === $restockRequest->user_id;
    }
}

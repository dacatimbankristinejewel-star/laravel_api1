<?php

namespace App\Policies\V1;

use App\Models\RestockRequest;
use App\Models\User;
use App\Permissions\V1\Abilities;

class RestockRequestPolicy
{
    /**
     * Authorization rules for restock requests. Each method returns true (allowed) or false (denied).
     * The rules read the abilities stored in the user's JWT.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateRestockRequest)
            || $user->tokenCan(Abilities::CreateOwnRestockRequest);
    }

    public function update(User $user, RestockRequest $restockRequest): bool
    {
        // Broad ability: any restock request
        if ($user->tokenCan(Abilities::UpdateRestockRequest)) {
            return true;
        }

        // "Own" ability: only a restock request the user owns
        if ($user->tokenCan(Abilities::UpdateOwnRestockRequest)) {
            return $user->id === $restockRequest->user_id;
        }

        return false;
    }

    public function replace(User $user, RestockRequest $restockRequest): bool
    {
        return $user->tokenCan(Abilities::ReplaceRestockRequest);
    }

    public function delete(User $user, RestockRequest $restockRequest): bool
    {
        // Broad ability: any restock request
        if ($user->tokenCan(Abilities::DeleteRestockRequest)) {
            return true;
        }

        // "Own" ability: only a restock request the user owns
        if ($user->tokenCan(Abilities::DeleteOwnRestockRequest)) {
            return $user->id === $restockRequest->user_id;
        }

        return false;
    }
}

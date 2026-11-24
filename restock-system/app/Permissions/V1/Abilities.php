<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Every ability name in one place, plus the rule that decides who receives which.
 * Format: resource:action. "own" means "only for things I own".
 */
final class Abilities
{
    // Restock request abilities
    public const CreateRestockRequest = 'restock-request:create';
    public const CreateOwnRestockRequest = 'restock-request:own:create';
    public const UpdateRestockRequest = 'restock-request:update';
    public const UpdateOwnRestockRequest = 'restock-request:own:update';
    public const ReplaceRestockRequest = 'restock-request:replace';
    public const DeleteRestockRequest = 'restock-request:delete';
    public const DeleteOwnRestockRequest = 'restock-request:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives. The list is written into the
     * JWT at login, so the policies can read it without querying the database.
     */
    public static function getAbilities(User $user): array
    {
        // Managers may act on anything
        if ($user->is_manager) {
            return [
                self::CreateRestockRequest,
                self::UpdateRestockRequest,
                self::ReplaceRestockRequest,
                self::DeleteRestockRequest,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own restock requests
        return [
            self::CreateOwnRestockRequest,
            self::UpdateOwnRestockRequest,
            self::DeleteOwnRestockRequest,
        ];
    }
}

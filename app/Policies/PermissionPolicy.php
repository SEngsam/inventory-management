<?php

namespace App\Policies;

use App\Models\User;

abstract class PermissionPolicy
{
    /**
     * Abilities map to the same spatie permissions the route middleware
     * checks, so an action is allowed exactly when its page would be.
     *
     * @return array<string, string>
     */
    abstract public static function permissions(): array;

    protected function allows(User $user, string $ability): bool
    {
        $permission = static::permissions()[$ability] ?? null;

        return $permission !== null && $user->checkPermissionTo($permission);
    }
}

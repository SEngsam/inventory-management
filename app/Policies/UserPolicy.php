<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'users.index',
            'create' => 'users.create',
            'update' => 'users.edit',
            'delete' => 'users.delete',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, User $model): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isNot($model) && $this->allows($user, 'delete');
    }
}

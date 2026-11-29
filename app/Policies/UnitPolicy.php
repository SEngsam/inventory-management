<?php

namespace App\Policies;

use App\Models\Unit;
use App\Models\User;

class UnitPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'products.units',
            'create' => 'units.create',
            'update' => 'units.edit',
            'delete' => 'units.delete',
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

    public function update(User $user, Unit $unit): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Unit $unit): bool
    {
        return $this->allows($user, 'delete');
    }
}

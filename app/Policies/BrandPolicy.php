<?php

namespace App\Policies;

use App\Models\Brand;
use App\Models\User;

class BrandPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'products.brands',
            'create' => 'brands.create',
            'update' => 'brands.edit',
            'delete' => 'brands.delete',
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

    public function update(User $user, Brand $brand): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Brand $brand): bool
    {
        return $this->allows($user, 'delete');
    }
}

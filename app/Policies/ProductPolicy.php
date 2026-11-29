<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'products.list',
            'view' => 'products.list',
            'create' => 'products.create',
            'update' => 'products.edit',
            'delete' => 'products.delete',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user, Product $product): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, Product $product): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->allows($user, 'delete');
    }
}

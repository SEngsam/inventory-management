<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'products.categories',
            'create' => 'categories.create',
            'update' => 'categories.edit',
            'delete' => 'categories.delete',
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

    public function update(User $user, Category $category): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Category $category): bool
    {
        return $this->allows($user, 'delete');
    }
}

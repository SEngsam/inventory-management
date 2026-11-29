<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'suppliers.index',
            'create' => 'suppliers.create',
            'update' => 'suppliers.edit',
            'delete' => 'suppliers.delete',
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

    public function update(User $user, Supplier $supplier): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $this->allows($user, 'delete');
    }
}

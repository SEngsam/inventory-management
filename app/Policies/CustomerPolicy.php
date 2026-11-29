<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'customers.index',
            'create' => 'customers.create',
            'update' => 'customers.edit',
            'delete' => 'customers.delete',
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

    public function update(User $user, Customer $customer): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $this->allows($user, 'delete');
    }
}

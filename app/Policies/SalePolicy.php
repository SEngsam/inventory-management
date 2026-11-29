<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'sales.index',
            'view' => 'sales.show',
            'create' => 'sales.create',
            'update' => 'sales.edit',
            'delete' => 'sales.delete',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user, Sale $sale): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, Sale $sale): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $this->allows($user, 'delete');
    }
}

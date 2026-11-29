<?php

namespace App\Policies;

use App\Models\Purchase;
use App\Models\User;

class PurchasePolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'purchases.index',
            'view' => 'purchases.show',
            'create' => 'purchases.create',
            'update' => 'purchases.edit',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user, Purchase $purchase): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, Purchase $purchase): bool
    {
        return $this->allows($user, 'update');
    }
}

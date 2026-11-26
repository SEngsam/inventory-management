<?php

namespace App\Policies;

use App\Models\SaleReturn;
use App\Models\User;

class SaleReturnPolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'sale-returns.index',
            'view' => 'sale-returns.show',
            'create' => 'sale-returns.create',
            'delete' => 'sale-returns.delete',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user, SaleReturn $saleReturn): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function delete(User $user, SaleReturn $saleReturn): bool
    {
        return $this->allows($user, 'delete');
    }
}

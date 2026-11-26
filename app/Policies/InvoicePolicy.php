<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy extends PermissionPolicy
{
    public static function permissions(): array
    {
        return [
            'viewAny' => 'invoices.index',
            'view' => 'invoices.show',
            'create' => 'invoices.create',
            'delete' => 'invoices.delete',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $this->allows($user, 'delete');
    }
}

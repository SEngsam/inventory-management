<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('serves invoice settings under settings.invoices', function () {
    actingAsAdmin();

    expect(route('settings.invoices'))->toEndWith('/settings/invoices');

    $this->get(route('settings.invoices'))->assertOk();
    $this->get(route('dashboard'))->assertSee(route('settings.invoices'), false);
});

it('renames the old permission without losing who holds it', function () {
    $permission = Permission::create(['name' => 'settings.settings.invoices']);
    $role = Role::create(['name' => 'accountant']);
    $role->givePermissionTo($permission);
    $user = User::factory()->create();
    $user->givePermissionTo($permission);

    (require database_path('migrations/2026_11_29_000001_rename_invoice_settings_permission.php'))->up();

    expect(Permission::where('name', 'settings.settings.invoices')->exists())->toBeFalse()
        ->and($role->fresh()->hasPermissionTo('settings.invoices'))->toBeTrue()
        ->and($user->fresh()->hasPermissionTo('settings.invoices'))->toBeTrue();
});

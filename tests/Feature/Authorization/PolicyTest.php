<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Policies\BrandPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\PermissionPolicy;
use App\Policies\ProductPolicy;
use App\Policies\PurchasePolicy;
use App\Policies\SalePolicy;
use App\Policies\SaleReturnPolicy;
use App\Policies\SupplierPolicy;
use App\Policies\UnitPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;

const POLICIES = [
    Brand::class => BrandPolicy::class,
    Category::class => CategoryPolicy::class,
    Customer::class => CustomerPolicy::class,
    Invoice::class => InvoicePolicy::class,
    Product::class => ProductPolicy::class,
    Purchase::class => PurchasePolicy::class,
    Sale::class => SalePolicy::class,
    SaleReturn::class => SaleReturnPolicy::class,
    Supplier::class => SupplierPolicy::class,
    Unit::class => UnitPolicy::class,
    User::class => UserPolicy::class,
];

dataset('policy abilities', function () {
    foreach (POLICIES as $model => $policy) {
        foreach ($policy::permissions() as $ability => $permission) {
            yield class_basename($model)." {$ability}" => [$model, $ability, $permission];
        }
    }
});

beforeEach(function () {
    $this->artisan('permissions:sync');
});

it('registers the permission policy for every main model', function () {
    foreach (POLICIES as $model => $policy) {
        expect(Gate::getPolicyFor($model))->toBeInstanceOf($policy)->toBeInstanceOf(PermissionPolicy::class);
    }
});

it('allows an ability only with its permission', function (string $model, string $ability, string $permission) {
    $target = in_array($ability, ['viewAny', 'create'], true) ? $model : $model::factory()->create();

    $without = User::factory()->create();
    $with = User::factory()->create();
    $with->givePermissionTo($permission);

    expect(Gate::forUser($without)->allows($ability, $target))->toBeFalse()
        ->and(Gate::forUser($with)->allows($ability, $target))->toBeTrue();
})->with('policy abilities');

it('allows admins every ability', function (string $model, string $ability) {
    $target = in_array($ability, ['viewAny', 'create'], true) ? $model : $model::factory()->create();

    expect(Gate::forUser(actingAsAdmin())->allows($ability, $target))->toBeTrue();
})->with('policy abilities');

it('never lets users delete their own account', function () {
    $admin = actingAsAdmin();

    expect(Gate::forUser($admin)->allows('delete', $admin))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('delete', User::factory()->create()))->toBeTrue();
});

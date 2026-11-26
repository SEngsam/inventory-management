<?php

use App\Livewire\Customers\CustomerForm;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Invoices\CreateInvoice;
use App\Livewire\Invoices\InvoiceList;
use App\Livewire\Products\BrandManager;
use App\Livewire\Products\CategoryManager;
use App\Livewire\Products\ProductForm;
use App\Livewire\Products\ProductList;
use App\Livewire\Products\UnitManager;
use App\Livewire\Purchases\PurchaseForm;
use App\Livewire\Sales\ReturnList;
use App\Livewire\Sales\SaleForm;
use App\Livewire\Sales\SaleList;
use App\Livewire\Suppliers\SupplierForm;
use App\Livewire\Suppliers\SupplierList;
use App\Livewire\Users\UserManager;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/**
 * Each case returns [permission, callback]. The callback runs the action
 * and returns a check that is true when the action had no effect.
 */
dataset('component actions', [
    'create a sale' => fn () => ['sales.create', function () {
        return [Livewire::test(SaleForm::class)->call('save'), fn () => Sale::count() === 0];
    }],
    'delete a sale' => fn () => ['sales.delete', function () {
        $sale = Sale::factory()->create();

        return [Livewire::test(SaleList::class)->call('delete', $sale->id), fn () => $sale->exists()];
    }],
    'delete a return' => fn () => ['sale-returns.delete', function () {
        $return = SaleReturn::factory()->create();

        return [Livewire::test(ReturnList::class)->call('confirmDelete', $return->id), fn () => $return->exists()];
    }],
    'create a purchase' => fn () => ['purchases.create', function () {
        return [Livewire::test(PurchaseForm::class)->call('save'), fn () => true];
    }],
    'issue an invoice' => fn () => ['invoices.create', function () {
        return [Livewire::test(CreateInvoice::class)->call('createInvoice'), fn () => Invoice::count() === 0];
    }],
    'delete invoices' => fn () => ['invoices.delete', function () {
        $invoice = Invoice::factory()->create();

        return [Livewire::test(InvoiceList::class)->set('selectedInvoices', [$invoice->id])->call('deleteSelected'), fn () => $invoice->exists()];
    }],
    'create a product' => fn () => ['products.create', function () {
        return [Livewire::test(ProductForm::class)->call('save'), fn () => Product::count() === 0];
    }],
    'delete products' => fn () => ['products.delete', function () {
        $product = Product::factory()->create();

        return [Livewire::test(ProductList::class)->set('selectedProducts', [$product->id])->call('deleteSelected'), fn () => $product->exists()];
    }],
    'delete categories' => fn () => ['categories.delete', function () {
        $category = Category::factory()->create();

        return [Livewire::test(CategoryManager::class)->set('selectedCategories', [$category->id])->call('deleteSelected'), fn () => $category->exists()];
    }],
    'edit a brand' => fn () => ['brands.edit', function () {
        $brand = Brand::factory()->create();

        return [Livewire::test(BrandManager::class)->call('edit', $brand->id), fn () => true];
    }],
    'delete units' => fn () => ['units.delete', function () {
        $unit = Unit::factory()->create();

        return [Livewire::test(UnitManager::class)->set('selectedUnits', [$unit->id])->call('deleteSelected'), fn () => $unit->exists()];
    }],
    'create a customer' => fn () => ['customers.create', function () {
        return [Livewire::test(CustomerForm::class)->set('name', 'Blocked')->call('save'), fn () => Customer::count() === 0];
    }],
    'delete a customer' => fn () => ['customers.delete', function () {
        $customer = Customer::factory()->create();

        return [Livewire::test(CustomerList::class)->call('delete', $customer->id), fn () => $customer->exists()];
    }],
    'update a supplier' => fn () => ['suppliers.edit', function () {
        $supplier = Supplier::factory()->create(['name' => 'Original']);

        return [
            Livewire::test(SupplierForm::class, ['supplier' => $supplier->id])->set('name', 'Changed')->call('save'),
            fn () => $supplier->fresh()->name === 'Original',
        ];
    }],
    'delete a supplier' => fn () => ['suppliers.delete', function () {
        $supplier = Supplier::factory()->create();

        return [Livewire::test(SupplierList::class)->call('delete', $supplier->id), fn () => $supplier->exists()];
    }],
    'delete a user' => fn () => ['users.delete', function () {
        $user = User::factory()->create();

        return [Livewire::test(UserManager::class)->call('delete', $user->id), fn () => $user->exists()];
    }],
]);

beforeEach(function () {
    $this->artisan('permissions:sync');
});

it('refuses actions to users without the matching permission', function (string $permission, Closure $act) {
    $this->actingAs(User::factory()->create());

    /** @var Testable $component */
    [$component, $unchanged] = $act();

    $component->assertForbidden();
    expect($unchanged())->toBeTrue();
})->with('component actions');

it('allows actions to users holding just the matching permission', function (string $permission, Closure $act) {
    $user = User::factory()->create();
    $user->givePermissionTo($permission);
    $this->actingAs($user);

    [$component] = $act();

    expect($component->effects['returns'] ?? null)->not->toBe(403);
    $component->assertStatus(200);
})->with('component actions');

describe('own account', function () {
    it('cannot be deleted from the user manager', function () {
        $admin = actingAsAdmin();

        Livewire::test(UserManager::class)->call('delete', $admin->id)->assertForbidden();

        $this->assertModelExists($admin);
    });

    it('cannot be removed through a bulk delete', function () {
        $admin = actingAsAdmin();
        $other = User::factory()->create();

        Livewire::test(UserManager::class)
            ->set('selectedUsers', [$other->id, $admin->id])
            ->call('deleteSelected')
            ->assertForbidden();

        $this->assertModelExists($admin);
        $this->assertModelExists($other);
    });

    it('does not offer a delete button for the signed-in user', function () {
        $admin = actingAsAdmin();
        $other = User::factory()->create();

        Livewire::test(UserManager::class)
            ->assertSeeHtml("delete({$other->id})")
            ->assertDontSeeHtml("delete({$admin->id})");
    });
});

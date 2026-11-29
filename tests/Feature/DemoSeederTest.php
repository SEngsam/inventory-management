<?php

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $seeder = app(DemoSeeder::class);
    $seeder->days = 21;
    $seeder->setContainer(app())->__invoke();
});

it('creates a catalog with months of activity', function () {
    expect(Product::count())->toBeGreaterThan(20)
        ->and(Customer::count())->toBeGreaterThanOrEqual(25)
        ->and(Sale::count())->toBeGreaterThan(40)
        ->and(Purchase::count())->toBeGreaterThan(0)
        ->and(Invoice::count())->toBeGreaterThan(0)
        ->and(SaleReturn::count())->toBeGreaterThan(0)
        ->and(Sale::min('sale_date'))->toBeLessThan(now()->subDays(14)->toDateString());
});

it('keeps every product in sync with the stock ledger', function () {
    $this->artisan('stock:reconcile')->assertSuccessful();
});

it('leaves some products low on stock', function () {
    expect(Product::whereColumn('stock_quantity', '<=', 'threshold_stock')->count())->toBeGreaterThan(0);
});

it('does not queue low-stock alerts for seeded history', function () {
    expect(DB::table('jobs')->count())->toBe(0);
});

it('creates demo users with their roles', function () {
    $admin = User::where('email', DemoSeeder::DEMO_EMAIL)->sole();

    expect($admin->hasRole('admin'))->toBeTrue()
        ->and(User::where('email', 'cashier@user.com')->sole()->can('sales.create'))->toBeTrue()
        ->and(User::where('email', 'cashier@user.com')->sole()->can('sales.delete'))->toBeFalse()
        ->and(User::where('email', 'storekeeper@user.com')->sole()->can('purchases.create'))->toBeTrue();

    $this->post(route('login'), ['email' => DemoSeeder::DEMO_EMAIL, 'password' => DemoSeeder::DEMO_PASSWORD])
        ->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertOk();
});

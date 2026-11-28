<?php

use App\Livewire\DashboardPanel;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Livewire\Livewire;

beforeEach(function () {
    actingAsAdmin();
});

it('renders with an empty database', function () {
    Livewire::test(DashboardPanel::class)->assertOk();
});

it('summarises products, customers and sales', function () {
    $product = Product::factory()->withStock(20)->create(['name' => 'Top Seller']);
    Customer::factory()->count(2)->create();

    app(SaleService::class)->save([
        'reference_no' => 'SL-DASH',
        'sale_date' => now()->toDateString(),
        'status' => Sale::STATUS_COMPLETED,
    ], [['product_id' => $product->id, 'quantity' => 4, 'unit_price' => 25]]);

    Livewire::test(DashboardPanel::class)
        ->assertSet('productCount', 1)
        ->assertSee('SL-DASH')
        ->assertSee('Top Seller');
});

it('counts only completed sales in totals and top sellers', function () {
    $sold = Product::factory()->withStock(20)->create(['name' => 'Completed Product']);
    $pending = Product::factory()->withStock(20)->create(['name' => 'Pending Product']);
    $sales = app(SaleService::class);

    foreach ([[$sold, Sale::STATUS_COMPLETED, 'SL-A'], [$pending, Sale::STATUS_PENDING, 'SL-B'], [$pending, Sale::STATUS_CANCELLED, 'SL-C']] as [$product, $status, $reference]) {
        $sales->save([
            'reference_no' => $reference,
            'sale_date' => now()->toDateString(),
            'status' => $status,
        ], [['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 10]]);
    }

    Livewire::test(DashboardPanel::class)
        ->assertSet('salesTotal', 20.0)
        ->assertSet('monthlySales', [now()->format('m') => 20])
        ->assertSet('topSellingProducts', [['name' => 'Completed Product', 'quantity' => 2]]);
});

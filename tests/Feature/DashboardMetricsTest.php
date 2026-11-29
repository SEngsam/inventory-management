<?php

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\DashboardMetrics;
use App\Services\SaleReturnService;
use App\Services\SaleService;
use Illuminate\Support\Carbon;

function recordSale(string $date, float $price, int $quantity = 1, string $status = Sale::STATUS_COMPLETED): Sale
{
    Carbon::setTestNow(Carbon::parse($date)->setTime(12, 0));

    $product = Product::factory()->withStock(100)->create();

    $sale = app(SaleService::class)->save([
        'reference_no' => 'SL-'.uniqid(),
        'sale_date' => $date,
        'status' => $status,
    ], [['product_id' => $product->id, 'quantity' => $quantity, 'unit_price' => $price]]);

    Carbon::setTestNow('2026-11-28 18:00:00');

    return $sale;
}

beforeEach(function () {
    Carbon::setTestNow('2026-11-28 18:00:00');
    $this->metrics = app(DashboardMetrics::class);
});

afterEach(fn () => Carbon::setTestNow());

it('totals completed sales for each of the last six months', function () {
    recordSale('2026-06-10', 500);
    recordSale('2026-09-03', 100, 2);
    recordSale('2026-09-20', 50);
    recordSale('2026-11-27', 30);
    recordSale('2026-11-27', 999, status: Sale::STATUS_PENDING);

    expect($this->metrics->monthlySales())->toBe([
        'labels' => ['Jun 2026', 'Jul 2026', 'Aug 2026', 'Sep 2026', 'Oct 2026', 'Nov 2026'],
        'values' => [500.0, 0.0, 0.0, 250.0, 0.0, 30.0],
    ]);
});

it('labels the chart with the real year across a year boundary', function () {
    Carbon::setTestNow('2027-02-15 09:00:00');

    expect($this->metrics->monthlySales()['labels'])
        ->toBe(['Sep 2026', 'Oct 2026', 'Nov 2026', 'Dec 2026', 'Jan 2027', 'Feb 2027']);
});

it('builds thirty daily points per sparkline, ending today', function () {
    recordSale('2026-11-28', 40, 2);
    recordSale('2026-10-30', 10);
    recordSale('2026-10-29', 999);

    $sparklines = $this->metrics->sparklines();

    expect($sparklines['sales'])->toHaveCount(30)
        ->and($sparklines['sales'][29])->toBe(80.0)
        ->and($sparklines['sales'][0])->toBe(10.0)
        ->and($sparklines['units'][29])->toBe(2)
        ->and(array_sum($sparklines['sales']))->toBe(90.0);
});

it('compares the last thirty days with the thirty before', function () {
    recordSale('2026-10-20', 100);
    recordSale('2026-11-20', 150);

    expect($this->metrics->changes()['sales'])->toBe(50.0);
});

it('reports no change when there is nothing to compare with', function () {
    recordSale('2026-11-20', 150);

    expect($this->metrics->changes())->toBe(['sales' => null, 'returns' => null]);
});

it('tracks returns over the same windows', function () {
    $older = recordSale('2026-10-20', 100, 2);
    $recent = recordSale('2026-11-20', 100, 2);
    $returns = app(SaleReturnService::class);

    Carbon::setTestNow('2026-10-22 12:00:00');
    $returns->create($older, ['reference_no' => 'RET-1', 'return_date' => '2026-10-22'], [$older->items->first()->product_id => 1]);
    Carbon::setTestNow('2026-11-22 12:00:00');
    $returns->create($recent, ['reference_no' => 'RET-2', 'return_date' => '2026-11-22'], [$recent->items->first()->product_id => 2]);
    Carbon::setTestNow('2026-11-28 18:00:00');

    expect($this->metrics->changes()['returns'])->toBe(100.0)
        ->and(array_sum($this->metrics->sparklines()['returns']))->toBe(200.0);
});

it('counts new customers and low stock products', function () {
    Customer::factory()->create(['created_at' => '2026-11-25 10:00:00']);
    Customer::factory()->create(['created_at' => '2026-09-01 10:00:00']);
    Product::factory()->withStock(2)->create(['threshold_stock' => 5]);
    Product::factory()->withStock(50)->create(['threshold_stock' => 5]);

    expect($this->metrics->newCustomers())->toBe(1)
        ->and($this->metrics->lowStockProducts())->toBe(1)
        ->and(array_sum($this->metrics->sparklines()['customers']))->toBe(1);
});

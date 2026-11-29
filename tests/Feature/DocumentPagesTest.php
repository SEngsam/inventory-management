<?php

use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleReturnService;
use App\Services\SaleService;
use App\Services\SettingsService;

beforeEach(function () {
    actingAsAdmin();
    app(SettingsService::class)->setMany([
        'company.name' => 'Northwind Retail',
        'company.address' => '12 Harbour Road',
        'company.phone' => '+1 555 0100',
    ]);

    $product = Product::factory()->withStock(10)->create(['name' => 'Desk Lamp']);
    $this->sale = app(SaleService::class)->save([
        'reference_no' => 'SL-DOC1',
        'sale_date' => '2026-08-02',
        'status' => Sale::STATUS_COMPLETED,
    ], [['product_id' => $product->id, 'quantity' => 3, 'unit_price' => 899]]);
});

it('shows the real total and the company details on a sale', function () {
    $this->get(route('sales.show', $this->sale->id))
        ->assertOk()
        ->assertSee('SL-DOC1')
        ->assertSee('$2,697.00')
        ->assertSee('Northwind Retail')
        ->assertSee('12 Harbour Road')
        ->assertSee('+1 555 0100')
        ->assertDontSee('Your Company Name')
        ->assertDontSee('City, Country')
        ->assertDontSee('Tapeli');
});

it('shows the company details on a return', function () {
    $return = app(SaleReturnService::class)->create($this->sale, [
        'reference_no' => 'RET-DOC1',
        'return_date' => '2026-08-05',
    ], [$this->sale->items->first()->product_id => 1]);

    $this->get(route('sale-returns.show', $return->id))
        ->assertOk()
        ->assertSee('RET-DOC1')
        ->assertSee('SL-DOC1')
        ->assertSee('Northwind Retail')
        ->assertDontSee('City, Country');
});

it('translates the sale page and its dates into Arabic', function () {
    auth()->user()->update(['locale' => 'ar']);

    $this->get(route('sales.show', $this->sale->id))
        ->assertOk()
        ->assertSee('dir="rtl"', false)
        ->assertSee(__('Sale Reference', locale: 'ar'))
        ->assertSee(__('Completed', locale: 'ar'))
        ->assertSee('أغسطس');
});

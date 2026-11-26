<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Testing\TestResponse;

function snapshotOf(TestResponse $page, string $component): string
{
    preg_match_all('/wire:snapshot="([^"]+)"/', $page->getContent(), $matches);

    foreach ($matches[1] as $encoded) {
        $snapshot = html_entity_decode($encoded, ENT_QUOTES);

        if ((json_decode($snapshot, true)['memo']['name'] ?? null) === $component) {
            return $snapshot;
        }
    }

    throw new RuntimeException("No snapshot for {$component} on the page.");
}

function callLivewire(string $snapshot, string $method, array $params = []): TestResponse
{
    return test()->withHeaders(['X-Livewire' => 'true'])->postJson('/livewire/update', [
        '_token' => csrf_token(),
        'components' => [[
            'snapshot' => $snapshot,
            'updates' => (object) [],
            'calls' => [['path' => '', 'method' => $method, 'params' => $params]],
        ]],
    ]);
}

beforeEach(function () {
    $this->artisan('permissions:sync');

    $product = Product::factory()->withStock(5)->create();
    $this->sale = app(SaleService::class)->save([
        'reference_no' => 'SL-AUTH',
        'sale_date' => now()->toDateString(),
        'status' => Sale::STATUS_COMPLETED,
    ], [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 5]]);

    $this->user = User::factory()->create();
    $this->user->givePermissionTo(['sales.index', 'sales.delete']);
    $this->actingAs($this->user);

    $this->snapshot = snapshotOf($this->get(route('sales.index'))->assertOk(), 'sales.sale-list');
});

it('runs actions for users who still have access to the page', function () {
    callLivewire($this->snapshot, 'delete', [$this->sale->id])->assertOk();

    $this->assertModelMissing($this->sale);
});

it('re-checks the page permission on every Livewire action', function () {
    $this->user->revokePermissionTo('sales.index');

    callLivewire($this->snapshot, 'delete', [$this->sale->id])->assertForbidden();

    $this->assertModelExists($this->sale);
});

it('rejects Livewire actions from guests', function () {
    auth()->logout();

    callLivewire($this->snapshot, 'delete', [$this->sale->id])->assertUnauthorized();

    $this->assertModelExists($this->sale);
});

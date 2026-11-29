<?php

namespace Database\Seeders;

use App\Events\StockFellBelowThreshold;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\PurchaseService;
use App\Services\SaleReturnService;
use App\Services\SaleService;
use App\Services\StockService;
use Faker\Generator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoSeeder extends Seeder
{
    public const DEMO_EMAIL = 'demo@user.com';

    public const DEMO_PASSWORD = 'password';

    public int $days = 120;

    private const CATALOG = [
        'Phones' => [
            ['Voltix S12 Smartphone', 'Voltix', 649.00, 25, 6],
            ['Voltix S12 Mini', 'Voltix', 499.00, 20, 5],
            ['Nordtek Flip 3', 'Nordtek', 899.00, 10, 3],
            ['Arcwave A5 Lite', 'Arcwave', 229.00, 40, 8],
        ],
        'Laptops' => [
            ['Lumina Book 14', 'Lumina', 1099.00, 12, 3],
            ['Lumina Book Pro 16', 'Lumina', 1899.00, 6, 2],
            ['Nordtek Air 13', 'Nordtek', 949.00, 10, 3],
        ],
        'Audio' => [
            ['Pulse Buds Pro', 'Pulse', 149.00, 60, 12],
            ['Pulse Studio Headphones', 'Pulse', 249.00, 25, 6],
            ['Arcwave Mini Speaker', 'Arcwave', 59.00, 50, 10],
            ['Kestrel Soundbar 2.1', 'Kestrel', 329.00, 12, 3],
        ],
        'Wearables' => [
            ['Voltix Watch 4', 'Voltix', 279.00, 20, 5],
            ['Pulse Fit Band', 'Pulse', 79.00, 45, 10],
        ],
        'Accessories' => [
            ['USB-C Fast Charger 30W', 'Voltix', 29.00, 120, 25],
            ['USB-C Cable 1m', 'Arcwave', 12.00, 200, 40],
            ['Wireless Charging Pad', 'Nordtek', 39.00, 70, 15],
            ['Laptop Sleeve 14"', 'Lumina', 35.00, 40, 8],
            ['Phone Case S12', 'Voltix', 19.00, 150, 30],
            ['Screen Protector S12', 'Voltix', 14.00, 180, 35],
            ['Power Bank 20000mAh', 'Kestrel', 49.00, 60, 12],
        ],
        'Networking' => [
            ['Kestrel Wi-Fi 6 Router', 'Kestrel', 139.00, 18, 4],
            ['Kestrel Mesh Node', 'Kestrel', 99.00, 24, 5],
            ['Gigabit Switch 8-Port', 'Nordtek', 45.00, 30, 6],
        ],
    ];

    public function run(
        StockService $stock,
        SaleService $sales,
        SaleReturnService $returns,
        PurchaseService $purchases,
        InvoiceService $invoices,
    ): void {
        fake()->seed(2026);
        app(Generator::class)->seed(2026);

        // Seeding replays months of history; alerting on every dip would queue
        // hundreds of emails for events that are long past.
        Event::forget(StockFellBelowThreshold::class);

        $start = now()->subDays($this->days)->startOfDay()->setTime(9, 0);

        $customers = new Collection;

        $this->travelTo($start, function () use ($stock, &$customers) {
            Artisan::call('permissions:sync');
            $this->createUsers();
            $this->createCatalog($stock);
            $customers = Customer::factory()->count(25)->create();
        });

        $suppliers = Supplier::all();

        for ($day = 1; $day <= $this->days; $day++) {
            $date = $start->copy()->addDays($day);

            $this->travelTo($date->copy()->setTime(9, 30), fn () => $this->restock($purchases, $suppliers, $day));

            if (fake()->boolean(15)) {
                $this->travelTo($date->copy()->setTime(10, 0), fn () => $customers->push(Customer::factory()->create()));
            }

            foreach (range(1, $this->salesOn($date)) as $index) {
                $this->travelTo($date->copy()->setTime(10 + $index, fake()->numberBetween(0, 59)),
                    fn () => $this->sell($sales, $customers));
            }

            if ($date->isWeekday() && fake()->boolean(35)) {
                $this->travelTo($date->copy()->setTime(16, 15), fn () => $this->invoice($invoices, $customers));
            }

            if (fake()->boolean(18)) {
                $this->travelTo($date->copy()->setTime(17, 0), fn () => $this->processReturn($returns));
            }

            if ($date->day === 1) {
                $this->travelTo($date->copy()->setTime(8, 0), fn () => $this->stockCount($stock));
            }
        }
    }

    private function createUsers(): void
    {
        User::query()->updateOrCreate(['email' => self::DEMO_EMAIL], [
            'name' => 'Demo Admin',
            'password' => Hash::make(self::DEMO_PASSWORD),
            'email_verified_at' => now(),
        ])->syncRoles('admin');

        $roles = [
            'cashier' => ['dashboard', 'sales.index', 'sales.show', 'sales.create', 'sale-returns.index',
                'sale-returns.show', 'sale-returns.create', 'invoices.index', 'invoices.show', 'invoices.create',
                'customers.index', 'customers.create', 'customers.edit', 'products.list'],
            'storekeeper' => ['dashboard', 'products.list', 'products.create', 'products.edit', 'purchases.index',
                'purchases.show', 'purchases.create', 'purchases.edit', 'suppliers.index', 'suppliers.create',
                'suppliers.edit', 'stock-movements.index'],
        ];

        foreach ($roles as $name => $permissions) {
            Role::findOrCreate($name)->syncPermissions($permissions);
        }

        User::query()->updateOrCreate(['email' => 'cashier@user.com'], [
            'name' => 'Rana Cashier',
            'password' => Hash::make(self::DEMO_PASSWORD),
            'email_verified_at' => now(),
        ])->syncRoles('cashier');

        User::query()->updateOrCreate(['email' => 'storekeeper@user.com'], [
            'name' => 'Omar Storekeeper',
            'password' => Hash::make(self::DEMO_PASSWORD),
            'email_verified_at' => now(),
        ])->syncRoles('storekeeper');
    }

    private function createCatalog(StockService $stock): void
    {
        $piece = Unit::create(['name' => 'Piece', 'short_code' => 'pc']);
        Unit::create(['name' => 'Box of 10', 'short_code' => 'box', 'base_unit_id' => $piece->id, 'operator' => '*', 'operator_value' => 10]);

        $brands = collect(['Voltix', 'Nordtek', 'Lumina', 'Arcwave', 'Pulse', 'Kestrel'])
            ->mapWithKeys(fn (string $name) => [$name => Brand::create(['name' => $name])]);

        foreach (['Northwind Distribution', 'Harbor Electronics Supply', 'Atlas Wholesale', 'Meridian Imports'] as $name) {
            Supplier::factory()->create(['name' => $name, 'company' => $name]);
        }

        $code = 100;

        foreach (self::CATALOG as $categoryName => $items) {
            $category = Category::create(['name' => $categoryName, 'code' => 'CAT-'.$code++]);

            foreach ($items as [$name, $brand, $price, $opening, $threshold]) {
                $product = Product::create([
                    'name' => $name,
                    'type' => 'standard',
                    'sku' => 'SKU-'.str_pad((string) $code++, 5, '0', STR_PAD_LEFT),
                    'price' => $price,
                    'tax_type' => 'percent',
                    'tax_value' => 5,
                    'category_id' => $category->id,
                    'brand_id' => $brands[$brand]->id,
                    'unit_id' => $piece->id,
                    'threshold_stock' => $threshold,
                    'has_warranty' => $price > 100,
                    'warranty_period' => $price > 100 ? 365 : null,
                ]);

                $stock->opening($product, $opening);
            }
        }
    }

    private function salesOn(Carbon $date): int
    {
        return $date->isWeekend() ? fake()->numberBetween(4, 8) : fake()->numberBetween(2, 5);
    }

    /**
     * @param  Collection<int, Customer>  $customers
     */
    private function sell(SaleService $sales, Collection $customers): void
    {
        $lines = $this->pickLines(fake()->numberBetween(1, 3), maxQuantity: 3);

        if ($lines === []) {
            return;
        }

        $status = fake()->randomElement([...array_fill(0, 18, Sale::STATUS_COMPLETED), Sale::STATUS_PENDING, Sale::STATUS_CANCELLED]);

        $sales->save([
            'reference_no' => 'SL-'.strtoupper(fake()->unique()->bothify('??####')),
            'sale_date' => now()->toDateString(),
            'status' => $status,
            'customer_id' => fake()->boolean(80) ? fake()->randomElement($customers->all())->id : null,
        ], array_map(fn (array $line) => [...$line, 'unit_price' => $line['price']], $lines));
    }

    /**
     * @param  Collection<int, Customer>  $customers
     */
    private function invoice(InvoiceService $invoices, Collection $customers): void
    {
        $lines = $this->pickLines(fake()->numberBetween(1, 4), maxQuantity: 5);

        if ($lines === []) {
            return;
        }

        $invoices->createFromSale(
            ['customer_id' => fake()->randomElement($customers->all())->id, 'issued_at' => now()],
            array_map(function (array $line) {
                $subtotal = $line['price'] * $line['quantity'];
                $tax = round($subtotal * 0.05, 2);

                return [
                    'product_id' => $line['product_id'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['price'],
                    'tax_value' => 5,
                    'tax_type' => 'percent',
                    'discount' => 0,
                    'line_tax' => $tax,
                    'line_total' => round($subtotal + $tax, 2),
                ];
            }, $lines),
        );
    }

    private function processReturn(SaleReturnService $returns): void
    {
        $sales = Sale::query()
            ->where('status', Sale::STATUS_COMPLETED)
            ->where('sale_date', '>=', now()->subDays(14)->toDateString())
            ->whereDoesntHave('returns')
            ->orderBy('id')
            ->get();

        if ($sales->isEmpty()) {
            return;
        }

        $sale = fake()->randomElement($sales->all());

        $returnable = $returns->returnableQuantities($sale);
        $productId = fake()->randomElement(array_keys($returnable));

        $returns->create($sale, [
            'reference_no' => 'RET-'.strtoupper(fake()->unique()->bothify('??####')),
            'return_date' => now()->toDateString(),
            'note' => fake()->randomElement(['Defective on arrival', 'Wrong colour', 'Changed mind', 'Damaged packaging']),
        ], [$productId => 1]);
    }

    /**
     * @param  Collection<int, Supplier>  $suppliers
     */
    private function restock(PurchaseService $purchases, Collection $suppliers, int $day): void
    {
        // No deliveries in the last ten days, so some products end up low and
        // the low-stock highlights have something to show.
        if ($day > $this->days - 10) {
            return;
        }

        $low = Product::all()->filter(fn (Product $product) => $product->stock_quantity <= $product->threshold_stock * 2);

        if ($low->isEmpty() || ($day % 7 !== 0 && $low->count() < 4)) {
            return;
        }

        $purchases->save([
            'supplier_id' => fake()->randomElement($suppliers->all())->id,
            'purchase_date' => now()->toDateString(),
            'reference_no' => 'PO-'.strtoupper(fake()->unique()->bothify('??####')),
            'status' => Purchase::STATUS_RECEIVED,
            'notes' => 'Weekly replenishment',
        ], $low->map(fn (Product $product) => [
            'product_id' => $product->id,
            'quantity' => max($product->threshold_stock * 4, 10),
            'unit_cost' => round((float) $product->price * 0.62, 2),
        ])->values()->all());
    }

    private function stockCount(StockService $stock): void
    {
        $product = fake()->randomElement(Product::where('stock_quantity', '>', 5)->orderBy('id')->get()->all());

        $stock->setLevel($product, $product->stock_quantity - 1, 'Monthly stock count: one unit missing');
    }

    /**
     * @return list<array{product_id: int, quantity: int, price: float}>
     */
    private function pickLines(int $count, int $maxQuantity): array
    {
        return Product::where('stock_quantity', '>', 0)->orderBy('id')->get()
            ->sortBy(fn () => fake()->randomFloat())
            ->take($count)
            ->map(fn (Product $product) => [
                'product_id' => $product->id,
                'quantity' => fake()->numberBetween(1, min($maxQuantity, $product->stock_quantity)),
                'price' => (float) $product->price,
            ])
            ->values()
            ->all();
    }

    private function travelTo(Carbon $moment, callable $callback): void
    {
        Carbon::setTestNow($moment);

        try {
            $callback();
        } finally {
            Carbon::setTestNow();
        }
    }
}

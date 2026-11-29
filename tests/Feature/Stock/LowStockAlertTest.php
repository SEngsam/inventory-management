<?php

use App\Enums\StockMovementType;
use App\Events\StockFellBelowThreshold;
use App\Jobs\LowStockAlert;
use App\Listeners\SendLowStockNotification;
use App\Models\Product;
use App\Models\User;
use App\Notifications\LowStockNotification;
use App\Services\StockService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

function sell(Product $product, int $quantity): void
{
    app(StockService::class)->remove(StockMovementType::Sale, [$product->id => $quantity]);
}

function stockManager(): User
{
    test()->artisan('permissions:sync');

    return tap(User::factory()->create())->givePermissionTo(LowStockNotification::RECIPIENT_PERMISSION);
}

describe('event', function () {
    beforeEach(fn () => Event::fake([StockFellBelowThreshold::class]));

    it('fires when stock crosses the threshold', function () {
        $product = Product::factory()->withStock(8)->create(['threshold_stock' => 5]);

        sell($product, 3);

        Event::assertDispatched(StockFellBelowThreshold::class, fn ($event) => $event->product->is($product)
            && $event->previousQuantity === 8
            && $event->product->stock_quantity === 5);
    });

    it('does not fire while stock stays above the threshold', function () {
        $product = Product::factory()->withStock(10)->create(['threshold_stock' => 5]);

        sell($product, 4);

        Event::assertNotDispatched(StockFellBelowThreshold::class);
    });

    it('does not fire again for a product that is already low', function () {
        $product = Product::factory()->withStock(4)->create(['threshold_stock' => 5]);

        sell($product, 1);

        Event::assertNotDispatched(StockFellBelowThreshold::class);
    });

    it('fires again after the product was restocked and dropped again', function () {
        $product = Product::factory()->withStock(6)->create(['threshold_stock' => 5]);

        sell($product, 2);
        app(StockService::class)->add(StockMovementType::Purchase, [$product->id => 10]);
        sell($product, 10);

        Event::assertDispatchedTimes(StockFellBelowThreshold::class, 2);
    });

    it('is handled by a queued listener', function () {
        Event::assertListening(StockFellBelowThreshold::class, SendLowStockNotification::class);

        expect(new SendLowStockNotification)->toBeInstanceOf(ShouldQueue::class);
    });
});

describe('notification', function () {
    beforeEach(fn () => Notification::fake());

    it('notifies users who can edit products when stock runs low', function () {
        $manager = stockManager();
        $clerk = User::factory()->create();
        $product = Product::factory()->withStock(6)->create(['threshold_stock' => 5]);

        sell($product, 2);

        Notification::assertSentTo($manager, LowStockNotification::class,
            fn (LowStockNotification $notification) => $notification->products->sole()->is($product));
        Notification::assertNotSentTo($clerk, LowStockNotification::class);
    });

    it('is not sent when the sale is rolled back', function () {
        stockManager();
        $product = Product::factory()->withStock(6)->create(['threshold_stock' => 5]);

        try {
            DB::transaction(function () use ($product) {
                sell($product, 2);

                throw new RuntimeException('Payment failed');
            });
        } catch (RuntimeException) {
        }

        Notification::assertNothingSent();
        expect($product)->toHaveStock(6);
    });

    it('is skipped if the product was restocked before the listener ran', function () {
        stockManager();
        $product = Product::factory()->withStock(10)->create(['threshold_stock' => 5]);

        (new SendLowStockNotification)->handle(new StockFellBelowThreshold($product, 6));

        Notification::assertNothingSent();
    });

    it('lists each product with its stock and threshold', function () {
        $product = Product::factory()->withStock(2)->create(['name' => 'Blue Widget', 'threshold_stock' => 5]);

        $mail = (new LowStockNotification(new Collection([$product])))->toMail(stockManager());

        expect($mail->subject)->toBe('Low stock: 1 product')
            ->and(implode("\n", $mail->introLines))->toContain('Blue Widget')->toContain('2 left, threshold 5');
    });
});

describe('daily digest job', function () {
    beforeEach(fn () => Notification::fake());

    it('includes only products at or below their own threshold', function () {
        $manager = stockManager();
        $low = Product::factory()->withStock(3)->create(['threshold_stock' => 5]);
        $atThreshold = Product::factory()->withStock(5)->create(['threshold_stock' => 5]);
        $fine = Product::factory()->withStock(20)->create(['threshold_stock' => 5]);

        (new LowStockAlert)->handle();

        Notification::assertSentTo($manager, LowStockNotification::class, fn (LowStockNotification $notification) => $notification->products->modelKeys() === (new Collection([$low, $atThreshold]))->sortBy('name')->values()->modelKeys()
            && ! $notification->products->contains($fine));
    });

    it('sends nothing when no product is low', function () {
        stockManager();
        Product::factory()->withStock(20)->create(['threshold_stock' => 5]);

        (new LowStockAlert)->handle();

        Notification::assertNothingSent();
    });
});

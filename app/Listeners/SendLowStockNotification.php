<?php

namespace App\Listeners;

use App\Events\StockFellBelowThreshold;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;

class SendLowStockNotification implements ShouldQueue
{
    public function handle(StockFellBelowThreshold $event): void
    {
        $product = $event->product->fresh();

        // Stock may have been replenished between the sale and this queued job.
        if ($product === null || $product->stock_quantity > $product->threshold_stock) {
            return;
        }

        Notification::send(
            LowStockNotification::recipients(),
            new LowStockNotification(new Collection([$product])),
        );
    }
}

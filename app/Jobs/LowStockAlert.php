<?php

namespace App\Jobs;

use App\Models\Product;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class LowStockAlert implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $products = Product::query()
            ->whereColumn('stock_quantity', '<=', 'threshold_stock')
            ->orderBy('name')
            ->get();

        if ($products->isEmpty()) {
            return;
        }

        Notification::send(LowStockNotification::recipients(), new LowStockNotification($products));
    }
}

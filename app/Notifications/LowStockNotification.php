<?php

namespace App\Notifications;

use App\Models\Product;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Spatie\Permission\Models\Permission;

class LowStockNotification extends Notification
{
    use Queueable;

    public const RECIPIENT_PERMISSION = 'products.edit';

    /**
     * @param  Collection<int, Product>  $products
     */
    public function __construct(
        public Collection $products,
    ) {}

    /**
     * @return Collection<int, User>
     */
    public static function recipients(): Collection
    {
        if (! Permission::where('name', self::RECIPIENT_PERMISSION)->exists()) {
            return new Collection;
        }

        return User::permission(self::RECIPIENT_PERMISSION)->get();
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject(trans_choice('messages.low_stock.subject', $this->products->count(), ['count' => $this->products->count()]))
            ->line(__('messages.low_stock.intro'));

        foreach ($this->products as $product) {
            $message->line(__('messages.low_stock.line', [
                'product' => $product->name,
                'sku' => $product->sku,
                'quantity' => $product->stock_quantity,
                'threshold' => $product->threshold_stock,
            ]));
        }

        return $message->action(__('messages.low_stock.action'), route('products.list'));
    }
}

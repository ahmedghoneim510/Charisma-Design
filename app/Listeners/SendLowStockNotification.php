<?php

namespace App\Listeners;

use App\Events\ProductLowStockAlert;
use Illuminate\Support\Facades\Log;

class SendLowStockNotification
{
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(ProductLowStockAlert $event): void
    {
      // i will use the log
        Log::warning('Low Stock Alert', [
            'product_id' => $event->product->id,
            'product_name' => $event->product->name,
            'sku' => $event->product->sku,
            'previous_stock' => $event->previousStock,
            'current_stock' => $event->currentStock,
            'low_stock_threshold' => $event->product->low_stock_threshold,
        ]);

    }
}

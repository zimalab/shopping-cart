<?php

namespace App\Service;

use App\Enums\StockAlertLevel;
use App\Jobs\SendLowStockMail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Vanilo\Cart\Facades\Cart;
use Vanilo\Foundation\Models\Order;
use Vanilo\Order\Contracts\OrderFactory;
use Vanilo\Order\Models\OrderItem;
use Vanilo\Order\Models\OrderStatus;

class CheckoutService
{
    public function checkout(): Order
    {
        /** @var OrderFactory $orderFactory */
        $orderFactory = app(OrderFactory::class);

        DB::transaction(function () use ($orderFactory, &$order) {
            $order = $orderFactory->createFromDataArray([
                'status' => OrderStatus::COMPLETED()
            ], Cart::getItems()->toArray());

            /** @var OrderItem $item */
            foreach ($order->getItems() as $item) {
                /** @var Product $product */

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item->quantity > $product->stock) {
                    throw new \RuntimeException("Not enough stock for product {$product->id}");
                }

                $item->name = $product->getName();
                $item->save();

                $product->stock -= $item->quantity;

                $newAlertLevel = StockAlertLevel::fromStock($product->stock);
                $currentLevel = $product->stock_alert_level
                    ? StockAlertLevel::from($product->stock_alert_level)
                    : null;

                if ($newAlertLevel !== $currentLevel && $newAlertLevel !== null) {
                    $product->stock_alert_level = $newAlertLevel->value;
                    SendLowStockMail::dispatch($product->getName(), $product->stock, $newAlertLevel);
                } elseif ($newAlertLevel === null) {
                    $product->stock_alert_level = null;
                }

                $product->save();
            }

            Cart::clear();
        });

        return $order;
    }
}

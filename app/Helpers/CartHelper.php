<?php

namespace App\Helpers;

use App\Models\Product;
use Vanilo\Cart\Facades\Cart;

class CartHelper
{
    public static function getCartItem(Product $product)
    {
        return Cart::getItems()->first(fn ($item) =>
            $item->getBuyable()->getId() === $product->getId()
        );
    }
}

<?php

namespace App\Livewire\Cart;

use App\Helpers\CartHelper;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Vanilo\Cart\Facades\Cart;

class AddToCart extends Component
{
    public Product $product;


    #[Computed]
    public function quantity(): int
    {
        $item = CartHelper::getCartItem($this->product);

        return $item?->quantity ?? 0;
    }

    public function add(): void
    {
        if (!$this->canIncrement()) {
            return;
        }

        Cart::addItem($this->product);
    }

    public function remove(): void
    {
        $item = CartHelper::getCartItem($this->product);

        if ($item->quantity <= 1) {
            Cart::removeItem($item);
        } else {
            $item->quantity--;
            $item->save();
        }
    }

    public function canIncrement(): bool
    {
        $item = CartHelper::getCartItem($this->product);
        return $item?->quantity < $this->product->stock;
    }

    public function render()
    {
        return view('livewire.cart.add-to-cart');
    }
}

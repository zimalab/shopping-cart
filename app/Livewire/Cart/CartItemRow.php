<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use Vanilo\Cart\Facades\Cart;
use Vanilo\Cart\Models\CartItem;

class CartItemRow extends Component
{
    public CartItem $item;

    public function increment(): void
    {
        if (!$this->canIncrement()) {
            return;
        }

        Cart::addItem($this->item->getBuyable());
        $this->dispatch('cart-updated');
        $this->item->refresh();
    }

    public function decrement(): void
    {
        if ($this->item->quantity <= 1) {
            Cart::removeItem($this->item);
        } else {
            $this->item->quantity--;
            $this->item->save();
        }

        $this->dispatch('cart-updated');
        $this->item->refresh();
    }

    public function remove(): void
    {
        Cart::removeItem($this->item);
        $this->dispatch('cart-updated');
        $this->item->refresh();
    }

    public function canIncrement(): bool
    {
        return $this->item->quantity < $this->item->product()->first()->stock;
    }

    public function render()
    {
        return view('livewire.cart.cart-item-row');
    }
}

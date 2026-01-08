<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use Vanilo\Cart\Facades\Cart;

class CartPage extends Component
{
    protected $listeners = ['cart-updated' => '$refresh'];

    public function checkout()
    {
        return redirect()->route('checkout.store');
    }

    public function render()
    {
        return view('livewire.cart.cart-page', [
            'items' => Cart::getItems(),
            'total' => Cart::total(),
        ])->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\Products;

use Livewire\Component;
use App\Models\Product;

class ProductsShow extends Component
{
    public Product $product;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function render()
    {
        return view('livewire.products.products-show')
            ->layout('layouts.app');
    }
}

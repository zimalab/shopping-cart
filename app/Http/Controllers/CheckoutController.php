<?php

namespace App\Http\Controllers;

use App\Service\CheckoutService;

class CheckoutController extends Controller
{
    public function store(CheckoutService $checkoutService)
    {
        $order = $checkoutService->checkout();

        return redirect()->route('products.list');
    }
}

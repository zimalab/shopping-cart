<?php

namespace App\Jobs;

use App\Enums\StockAlertLevel;
use App\Mail\LowStockMail;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendLowStockMail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private Product $product,
        private StockAlertLevel $alertLevel
    )
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::send(new LowStockMail($this->product, $this->alertLevel));
    }
}

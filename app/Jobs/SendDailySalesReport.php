<?php

namespace App\Jobs;

use App\Mail\DailySalesReportMail;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Vanilo\Order\Models\Order;
use Vanilo\Order\Models\OrderStatus;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $today = Carbon::today();

        $orders = Order::query()
            ->whereDate('ordered_at', $today)
            ->where('status', OrderStatus::COMPLETED)
            ->with('items')
            ->get();

        if ($orders->isEmpty()) {
            return;
        }

        $items = $orders
            ->flatMap->items
            ->groupBy('product_id')
            ->map(function ($items) {
                return (object) [
                    'name'     => $items->first()->name,
                    'quantity' => $items->sum('quantity'),
                    'total'    => $items->sum('total'),
                ];
            });

        $total = $items->sum('total');

        Mail::send(new DailySalesReportMail($items, $total));
    }
}

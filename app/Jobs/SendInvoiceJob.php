<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Order;
use App\Mail\InvoiceMail;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;


class SendInvoiceJob implements ShouldQueue
{
     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

     protected $orderId;

      public function __construct($orderId)
    {
        $this->orderId = $orderId;
    }


    public function handle()
    {
        $order = Order::with('user')->find($this->orderId);

        if (!$order) return;

        Mail::to($order->user->email)->send(new InvoiceMail($order));
    }
}

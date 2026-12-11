<?php

namespace App\Listeners;

use App\Events\OrderPaid;
use App\Mail\PaymentReceived;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendPaymentReceivedEmail implements ShouldHandleEventsAfterCommit, ShouldQueue
{
    public function handle(OrderPaid $event): void
    {
        $order = $event->order;

        Mail::to($order->customer_email, $order->customer_name)->send(new PaymentReceived($order));
    }
}

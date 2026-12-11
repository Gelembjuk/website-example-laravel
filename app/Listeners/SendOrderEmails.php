<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\NewOrderForAdmin;
use App\Mail\OrderConfirmation;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

/**
 * Queued, so a slow mail server never slows down the checkout. On shared
 * hosting the queue is worked by the scheduler (see routes/console.php).
 */
class SendOrderEmails implements ShouldHandleEventsAfterCommit, ShouldQueue
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('items');

        Mail::to($order->customer_email, $order->customer_name)->send(new OrderConfirmation($order));
        Mail::to((string) config('site.admin_email'))->send(new NewOrderForAdmin($order));
    }
}

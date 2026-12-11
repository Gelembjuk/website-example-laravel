<?php

namespace App\Actions\Shop;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderPaid;
use App\Models\Order;

/**
 * Records a payment. Safe to call twice: payment providers retry webhooks,
 * and a second call for a paid order does nothing.
 */
class MarkOrderPaid
{
    public function handle(Order $order, ?string $reference = null): void
    {
        if ($order->isPaid()) {
            return;
        }

        $order->forceFill([
            'payment_status' => PaymentStatus::Paid,
            'payment_reference' => $reference ?? $order->payment_reference,
            'paid_at' => now(),
            'status' => $order->status === OrderStatus::Pending ? OrderStatus::Processing : $order->status,
        ])->save();

        OrderPaid::dispatch($order);
    }
}

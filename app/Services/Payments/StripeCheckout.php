<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use RuntimeException;

/**
 * Stripe Checkout through Stripe's REST API with Laravel's HTTP client: no SDK
 * to install, and the HTTP client is easy to fake in tests (Http::fake()).
 *
 * Flow: create a Checkout Session -> redirect the customer to Stripe -> Stripe
 * calls our webhook (StripeWebhookController) -> MarkOrderPaid. The redirect
 * back to the success page is NOT proof of payment; only the webhook is.
 *
 * @see https://docs.stripe.com/api/checkout/sessions/create
 */
class StripeCheckout
{
    /**
     * Creates a Checkout Session for the order and returns the URL to send the customer to.
     */
    public function createSession(Order $order): string
    {
        $lineItems = $order->items->map(fn (OrderItem $item): array => [
            'quantity' => $item->quantity,
            'price_data' => [
                'currency' => strtolower($order->currency),
                'unit_amount' => $item->unit_price,
                'product_data' => ['name' => $item->product_name],
            ],
        ]);

        if ($order->shipping_total > 0) {
            $lineItems->push([
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'unit_amount' => $order->shipping_total,
                    'product_data' => ['name' => __('Shipping')],
                ],
            ]);
        }

        $response = $this->client()->asForm()->post('checkout/sessions', [
            'mode' => 'payment',
            'customer_email' => $order->customer_email,
            'client_reference_id' => $order->number,
            'metadata' => ['order_number' => $order->number],
            'line_items' => $lineItems->all(),
            'success_url' => URL::signedRoute('checkout.success', $order),
            'cancel_url' => URL::signedRoute('checkout.success', ['order' => $order, 'cancelled' => 1]),
        ])->throw();

        $order->forceFill(['payment_reference' => $response->json('id')])->save();

        return (string) $response->json('url');
    }

    /**
     * Checks the Stripe-Signature header of a webhook call.
     *
     * @see https://docs.stripe.com/webhooks#verify-manually
     */
    public function verifySignature(string $payload, string $header, int $toleranceSeconds = 300): bool
    {
        $secret = (string) config('services.stripe.webhook_secret');

        if ($secret === '' || $header === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, '');

            if ($key === 't') {
                $timestamp = (int) $value;
            } elseif ($key === 'v1') {
                $signatures[] = $value;
            }
        }

        if ($timestamp === null || abs(time() - $timestamp) > $toleranceSeconds) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function client(): PendingRequest
    {
        $secret = (string) config('services.stripe.secret');

        if ($secret === '') {
            throw new RuntimeException('Stripe is not configured: set STRIPE_SECRET in .env.');
        }

        return Http::baseUrl((string) config('services.stripe.api_base'))
            ->withToken($secret)
            ->timeout(15)
            ->retry(2, 200, throw: false);
    }
}

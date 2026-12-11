<?php

namespace App\Http\Controllers\Shop;

use App\Actions\Shop\MarkOrderPaid;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payments\StripeCheckout;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Stripe calls this after a payment. Register the URL
 * https://your-site/stripe/webhook in the Stripe dashboard for the event
 * `checkout.session.completed` and put its signing secret in STRIPE_WEBHOOK_SECRET.
 */
class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeCheckout $stripe, MarkOrderPaid $markOrderPaid): Response
    {
        if (! $stripe->verifySignature($request->getContent(), (string) $request->header('Stripe-Signature'))) {
            abort(400, 'Invalid signature.');
        }

        $event = $request->json()->all();

        if (($event['type'] ?? null) === 'checkout.session.completed'
            && ($event['data']['object']['payment_status'] ?? null) === 'paid') {
            $session = $event['data']['object'];

            $order = Order::query()->where('number', $session['metadata']['order_number'] ?? '')->first();

            if ($order !== null && $order->total === (int) ($session['amount_total'] ?? -1)) {
                $markOrderPaid->handle($order, (string) $session['id']);
            }
        }

        // Always 200 for a valid call, or Stripe keeps retrying events we do not handle.
        return response()->noContent(200);
    }
}

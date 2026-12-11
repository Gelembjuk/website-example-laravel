<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Events\OrderPaid;
use App\Events\OrderPlaced;
use App\Livewire\Shop\Checkout;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart\Cart;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;

beforeEach(function () {
    config([
        'services.stripe.secret' => 'sk_test_123',
        'services.stripe.webhook_secret' => 'whsec_test',
    ]);
});

/**
 * Builds a webhook call the way Stripe signs it.
 *
 * @param  array<string, mixed>  $event
 */
function stripeWebhook(array $event, string $secret = 'whsec_test'): TestResponse
{
    $payload = json_encode($event);
    $timestamp = time();
    $signature = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

    return test()->call('POST', route('stripe.webhook'), [], [], [], [
        'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$signature}",
        'CONTENT_TYPE' => 'application/json',
    ], $payload);
}

function checkoutCompleted(Order $order, ?int $amount = null): array
{
    return [
        'type' => 'checkout.session.completed',
        'data' => ['object' => [
            'id' => 'cs_test_1',
            'payment_status' => 'paid',
            'amount_total' => $amount ?? $order->total,
            'metadata' => ['order_number' => $order->number],
        ]],
    ];
}

test('paying by card redirects to a stripe checkout session', function () {
    Event::fake([OrderPlaced::class]);
    Http::fake([
        'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']),
    ]);
    app(Cart::class)->add(Product::factory()->create(['price' => 2500]));

    Livewire::test(Checkout::class)
        ->set('form.name', 'Ada')
        ->set('form.email', 'ada@example.com')
        ->set('form.address', '1 Main Street')
        ->set('form.city', 'Berlin')
        ->set('form.postcode', '10115')
        ->set('form.country', 'DE')
        ->set('form.paymentMethod', PaymentMethod::Stripe->value)
        ->call('placeOrder')
        ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_1');

    expect(Order::sole()->payment_reference)->toBe('cs_test_1');

    Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer sk_test_123')
        && $request['line_items'][0]['price_data']['unit_amount'] === 2500
        && $request['metadata']['order_number'] === Order::sole()->number);
});

test('a signed webhook marks the order as paid', function () {
    Event::fake([OrderPaid::class]);
    $order = Order::factory()->create(['payment_method' => PaymentMethod::Stripe]);

    stripeWebhook(checkoutCompleted($order))->assertOk();

    expect($order->fresh())
        ->payment_status->toBe(PaymentStatus::Paid)
        ->status->toBe(OrderStatus::Processing)
        ->paid_at->not->toBeNull();

    Event::assertDispatchedTimes(OrderPaid::class, 1);
});

test('a repeated webhook does not pay twice', function () {
    Event::fake([OrderPaid::class]);
    $order = Order::factory()->create();

    stripeWebhook(checkoutCompleted($order))->assertOk();
    stripeWebhook(checkoutCompleted($order))->assertOk();

    Event::assertDispatchedTimes(OrderPaid::class, 1);
});

test('a webhook with a wrong signature is rejected', function () {
    $order = Order::factory()->create();

    stripeWebhook(checkoutCompleted($order), secret: 'whsec_wrong')->assertStatus(400);

    expect($order->fresh()->isPaid())->toBeFalse();
});

test('a webhook with a different amount does not mark the order paid', function () {
    $order = Order::factory()->create();

    stripeWebhook(checkoutCompleted($order, amount: 1))->assertOk();

    expect($order->fresh()->isPaid())->toBeFalse();
});

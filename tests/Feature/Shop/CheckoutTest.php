<?php

use App\Actions\Shop\CheckoutData;
use App\Actions\Shop\PlaceOrder;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Events\OrderPlaced;
use App\Exceptions\OutOfStockException;
use App\Listeners\SendOrderEmails;
use App\Livewire\Shop\Checkout;
use App\Mail\NewOrderForAdmin;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\Cart;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

function fillCheckout(Testable $component): Testable
{
    return $component
        ->set('form.name', 'Ada Lovelace')
        ->set('form.email', 'ada@example.com')
        ->set('form.address', '1 Main Street')
        ->set('form.city', 'Berlin')
        ->set('form.postcode', '10115')
        ->set('form.country', 'DE')
        ->set('form.paymentMethod', PaymentMethod::BankTransfer->value);
}

test('the checkout sends an empty cart back to the cart page', function () {
    $this->get(route('checkout'))->assertRedirect(route('cart'));
});

test('a guest can place an order paid by bank transfer', function () {
    Event::fake([OrderPlaced::class]);
    $product = Product::factory()->create(['price' => 2000, 'stock' => 5]);
    app(Cart::class)->add($product, 2);

    fillCheckout(Livewire::test(Checkout::class))
        ->call('placeOrder')
        ->assertHasNoErrors()
        ->assertRedirect();

    $order = Order::sole();

    expect($order)
        ->user_id->toBeNull()
        ->status->toBe(OrderStatus::Pending)
        ->payment_status->toBe(PaymentStatus::Unpaid)
        ->subtotal->toBe(4000)
        ->shipping_total->toBe(490)
        ->total->toBe(4490)
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->product_name)->toBe($product->name)
        ->and($product->fresh()->stock)->toBe(3)
        ->and(app(Cart::class)->isEmpty())->toBeTrue();

    Event::assertDispatched(OrderPlaced::class);
});

test('a signed-in customer gets the order on their account', function () {
    $user = User::factory()->create();
    app(Cart::class)->add(Product::factory()->create());

    $this->actingAs($user);
    fillCheckout(Livewire::test(Checkout::class))->call('placeOrder')->assertHasNoErrors();

    expect(Order::sole()->user_id)->toBe($user->id);
});

test('the checkout validates the form', function () {
    app(Cart::class)->add(Product::factory()->create());

    Livewire::test(Checkout::class)
        ->set('form.email', 'not-an-email')
        ->set('form.country', 'XX')
        ->set('form.paymentMethod', PaymentMethod::Stripe->value)
        ->call('placeOrder')
        ->assertHasErrors([
            'form.name' => 'required',
            'form.email' => 'email',
            'form.country' => 'in',
            // Stripe is not configured in tests, so it is not an allowed choice.
            'form.paymentMethod' => 'in',
        ]);

    expect(Order::count())->toBe(0);
});

test('a quantity is lowered to the stock left when the customer comes back', function () {
    $product = Product::factory()->create(['stock' => 2]);
    app(Cart::class)->add($product, 2);

    // Someone else bought one in the meantime.
    $component = fillCheckout(Livewire::test(Checkout::class));
    $product->update(['stock' => 1]);

    // The cart now caps the line at 1, so the order goes through with 1.
    $component->call('placeOrder')->assertHasNoErrors();

    expect(Order::sole()->items->first()->quantity)->toBe(1)
        ->and($product->fresh()->stock)->toBe(0);
});

test('an order is refused when stock runs out during the checkout itself', function () {
    $product = Product::factory()->create(['stock' => 1]);
    $cart = app(Cart::class);
    $cart->add($product);
    $cart->lines(); // the cart was read...

    Product::query()->whereKey($product->id)->update(['stock' => 0]); // ...then someone else bought it

    expect(fn () => (new PlaceOrder($cart))->handle(new CheckoutData(
        name: 'Ada', email: 'ada@example.com', phone: null, address: '1 Main Street', city: 'Berlin',
        postcode: '10115', country: 'DE', notes: null, paymentMethod: PaymentMethod::BankTransfer,
    )))->toThrow(OutOfStockException::class);

    expect(Order::count())->toBe(0)
        ->and($product->fresh()->stock)->toBe(0);
});

test('order emails go to the customer and the shop owner', function () {
    Mail::fake();
    $order = Order::factory()->has(OrderItem::factory(), 'items')->create(['customer_email' => 'ada@example.com']);

    app(SendOrderEmails::class)->handle(new OrderPlaced($order));

    Mail::assertSent(OrderConfirmation::class, fn ($mail) => $mail->hasTo('ada@example.com'));
    Mail::assertSent(NewOrderForAdmin::class, fn ($mail) => $mail->hasTo('owner@example.com'));
});

test('the order confirmation email renders with bank details', function () {
    $order = Order::factory()->has(OrderItem::factory(), 'items')->create();

    (new OrderConfirmation($order))
        ->assertSeeInHtml($order->number)
        ->assertSeeInHtml('IBAN');
});

test('the thank you page needs a signed link', function () {
    $order = Order::factory()->create();

    $this->get(route('checkout.success', $order))->assertForbidden();
    $this->get(URL::signedRoute('checkout.success', $order))
        ->assertOk()
        ->assertSee($order->number);
});

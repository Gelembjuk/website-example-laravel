<?php

namespace App\Livewire\Shop;

use App\Actions\Shop\PlaceOrder;
use App\Enums\PaymentMethod;
use App\Exceptions\OutOfStockException;
use App\Livewire\Forms\CheckoutForm;
use App\Services\Cart\Cart;
use App\Services\Payments\StripeCheckout;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::site')]
class Checkout extends Component
{
    public CheckoutForm $form;

    public function mount(Cart $cart): void
    {
        if ($cart->isEmpty()) {
            $this->redirectRoute('cart', navigate: true);

            return;
        }

        $this->form->fillFromUser(Auth::user());
    }

    public function placeOrder(PlaceOrder $placeOrder, StripeCheckout $stripe): void
    {
        $data = $this->form->toData();

        try {
            $order = $placeOrder->handle($data, Auth::user());
        } catch (OutOfStockException $exception) {
            $this->addError('cart', $exception->getMessage());
            $this->dispatch('cart-updated');

            return;
        }

        if ($order->payment_method === PaymentMethod::Stripe) {
            // An external URL: a normal redirect, not wire:navigate.
            $this->redirect($stripe->createSession($order->load('items')));

            return;
        }

        $this->redirect(URL::signedRoute('checkout.success', $order), navigate: true);
    }

    public function render(Cart $cart): View
    {
        return view('livewire.shop.checkout', [
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
            'paymentMethods' => PaymentMethod::available(),
            'countries' => config('shop.shipping.countries'),
        ])->title(__('Checkout'));
    }
}

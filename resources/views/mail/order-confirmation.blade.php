<x-mail::message>
# {{ __('Thank you for your order!') }}

{{ __('Hello :name, we have received your order :number.', ['name' => $order->customer_name, 'number' => $order->number]) }}

@include('mail.partials.order-lines')

@if ($order->payment_method === \App\Enums\PaymentMethod::BankTransfer && ! $order->isPaid())
**{{ __('Please pay by bank transfer') }}**

{{ __('Use your order number :number as the payment reference.', ['number' => $order->number]) }}

<x-mail::panel>
{!! nl2br(e(config('shop.payments.bank_transfer.details'))) !!}
</x-mail::panel>
@endif

**{{ __('Delivery address') }}**<br>
{{ $order->customer_name }}<br>
{{ $order->shipping_address }}<br>
{{ $order->shipping_postcode }} {{ $order->shipping_city }}, {{ $order->shipping_country }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>

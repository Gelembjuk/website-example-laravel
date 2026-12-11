<x-mail::message>
# {{ __('Payment received') }}

{{ __('Hello :name, your payment of :total for order :number has arrived. We are preparing your parcel.', ['name' => $order->customer_name, 'total' => $order->money($order->total), 'number' => $order->number]) }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>

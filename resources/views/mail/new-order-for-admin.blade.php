<x-mail::message>
# {{ __('New order :number', ['number' => $order->number]) }}

{{ $order->customer_name }} ({{ $order->customer_email }}) — {{ $order->payment_method->getLabel() }}

@include('mail.partials.order-lines')

<x-mail::button :url="\App\Filament\Resources\Orders\OrderResource::getUrl('view', ['record' => $order])">
{{ __('Open in admin') }}
</x-mail::button>
</x-mail::message>

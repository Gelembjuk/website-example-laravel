<x-mail::table>
| {{ __('Product') }} | {{ __('Qty') }} | {{ __('Total') }} |
|:--|:-:|--:|
@foreach ($order->items as $item)
| {{ $item->product_name }} | {{ $item->quantity }} | {{ $order->money($item->line_total) }} |
@endforeach
| **{{ __('Subtotal') }}** | | {{ $order->money($order->subtotal) }} |
| **{{ __('Shipping') }}** | | {{ $order->shipping_total === 0 ? __('Free') : $order->money($order->shipping_total) }} |
| **{{ __('Total') }}** | | **{{ $order->money($order->total) }}** |
</x-mail::table>

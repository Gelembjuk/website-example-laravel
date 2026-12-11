@props(['order'])

<div {{ $attributes->class('rounded-xl border border-zinc-200 dark:border-zinc-800') }}>
    <ul class="divide-y divide-zinc-200 dark:divide-zinc-800">
        @foreach ($order->items as $item)
            <li class="flex justify-between gap-4 px-6 py-4 text-sm">
                <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                <span class="font-medium">{{ $order->money($item->line_total) }}</span>
            </li>
        @endforeach
    </ul>
    <dl class="space-y-2 border-t border-zinc-200 px-6 py-4 text-sm dark:border-zinc-800">
        <div class="flex justify-between"><dt>{{ __('Subtotal') }}</dt><dd>{{ $order->money($order->subtotal) }}</dd></div>
        <div class="flex justify-between"><dt>{{ __('Shipping') }}</dt><dd>{{ $order->shipping_total === 0 ? __('Free') : $order->money($order->shipping_total) }}</dd></div>
        <div class="flex justify-between text-base font-semibold text-zinc-900 dark:text-white"><dt>{{ __('Total') }}</dt><dd>{{ $order->money($order->total) }}</dd></div>
    </dl>
</div>

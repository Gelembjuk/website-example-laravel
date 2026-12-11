<x-layouts::app :title="__('Order :number', ['number' => $order->number])">
    <flux:link :href="route('account.orders.index')" wire:navigate class="text-sm">&larr; {{ __('My orders') }}</flux:link>

    <flux:heading size="xl" level="1" class="mt-4">{{ __('Order :number', ['number' => $order->number]) }}</flux:heading>
    <flux:text class="mt-2">
        {{ $order->created_at?->isoFormat('LLL') }} &middot; {{ $order->status->getLabel() }} &middot; {{ $order->payment_status->getLabel() }}
    </flux:text>

    <div class="mt-6 grid max-w-4xl gap-6 md:grid-cols-2">
        <x-site.order-summary :order="$order" />

        <div class="rounded-xl border border-zinc-200 p-6 text-sm dark:border-zinc-700">
            <flux:heading>{{ __('Delivery address') }}</flux:heading>
            <p class="mt-2">
                {{ $order->customer_name }}<br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_postcode }} {{ $order->shipping_city }}, {{ $order->shipping_country }}
            </p>
            <flux:heading class="mt-4">{{ __('Payment') }}</flux:heading>
            <p class="mt-2">{{ $order->payment_method->getLabel() }}</p>
        </div>
    </div>
</x-layouts::app>

<div class="mt-4 overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
    <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
        <thead class="bg-zinc-50 text-start dark:bg-zinc-900">
            <tr>
                <th scope="col" class="px-4 py-3 text-start font-medium">{{ __('Order') }}</th>
                <th scope="col" class="px-4 py-3 text-start font-medium">{{ __('Date') }}</th>
                <th scope="col" class="px-4 py-3 text-start font-medium">{{ __('Status') }}</th>
                <th scope="col" class="px-4 py-3 text-end font-medium">{{ __('Total') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
            @foreach ($orders as $order)
                <tr>
                    <td class="px-4 py-3"><flux:link :href="route('account.orders.show', $order)" wire:navigate>{{ $order->number }}</flux:link></td>
                    <td class="px-4 py-3">{{ $order->created_at?->isoFormat('LL') }}</td>
                    <td class="px-4 py-3">
                        <flux:badge size="sm" :color="$order->status->badgeColor()">{{ $order->status->getLabel() }}</flux:badge>
                        @unless ($order->isPaid())
                            <flux:badge size="sm" color="amber">{{ $order->payment_status->getLabel() }}</flux:badge>
                        @endunless
                    </td>
                    <td class="px-4 py-3 text-end">{{ $order->money($order->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

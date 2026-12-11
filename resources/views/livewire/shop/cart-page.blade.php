<div>
    <x-site.page-header :title="__('Your cart')" />

    <x-site.container class="py-10">
        @if ($lines->isEmpty())
            <div class="py-16 text-center">
                <p class="text-zinc-600 dark:text-zinc-400">{{ __('Your cart is empty.') }}</p>
                <flux:button class="mt-6" :href="route('shop.index')" wire:navigate>{{ __('Browse the shop') }}</flux:button>
            </div>
        @else
            <div class="grid gap-10 lg:grid-cols-[1fr_20rem]">
                <ul class="divide-y divide-zinc-200 border-y border-zinc-200 dark:divide-zinc-800 dark:border-zinc-800">
                    @foreach ($lines as $line)
                        <li class="flex items-center gap-4 py-4" wire:key="line-{{ $line->product->id }}">
                            <a href="{{ route('shop.product', $line->product) }}" wire:navigate class="size-20 shrink-0 overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                @if ($line->product->imageUrl())
                                    <img src="{{ $line->product->imageUrl() }}" alt="" class="size-full object-cover">
                                @else
                                    <x-site.placeholder :text="$line->product->name" />
                                @endif
                            </a>
                            <div class="flex-1">
                                <a href="{{ route('shop.product', $line->product) }}" wire:navigate class="font-medium hover:underline">{{ $line->product->name }}</a>
                                <p class="text-sm text-zinc-500">{{ $line->product->formattedPrice() }}</p>
                            </div>
                            <flux:input type="number" min="0" :max="$line->product->stock" value="{{ $line->quantity }}" class="w-20"
                                        wire:change="updateQuantity({{ $line->product->id }}, $event.target.value)" :aria-label="__('Quantity')" />
                            <p class="w-24 text-end font-medium">{{ \App\Support\Money::format($line->total()) }}</p>
                            <flux:button variant="ghost" size="sm" icon="trash" wire:click="remove({{ $line->product->id }})" :aria-label="__('Remove')" />
                        </li>
                    @endforeach
                </ul>

                <aside class="h-fit rounded-xl border border-zinc-200 p-6 dark:border-zinc-800">
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt>{{ __('Subtotal') }}</dt><dd>{{ \App\Support\Money::format($totals->subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt>{{ __('Shipping') }}</dt><dd>{{ $totals->shipping === 0 ? __('Free') : \App\Support\Money::format($totals->shipping) }}</dd></div>
                        <div class="flex justify-between border-t border-zinc-200 pt-2 text-base font-semibold dark:border-zinc-800"><dt>{{ __('Total') }}</dt><dd>{{ \App\Support\Money::format($totals->total()) }}</dd></div>
                    </dl>
                    @if ($totals->shipping > 0 && config('shop.shipping.free_from') > 0)
                        <p class="mt-3 text-xs text-zinc-500">{{ __('Free shipping from :amount.', ['amount' => \App\Support\Money::format((int) config('shop.shipping.free_from'))]) }}</p>
                    @endif
                    <flux:button variant="primary" class="mt-6 w-full" :href="route('checkout')" wire:navigate>{{ __('Checkout') }}</flux:button>
                </aside>
            </div>
        @endif
    </x-site.container>
</div>

@props(['product'])

<article class="group flex flex-col">
    <a href="{{ route('shop.product', $product) }}" wire:navigate class="relative block aspect-square overflow-hidden rounded-xl bg-zinc-100 dark:bg-zinc-800">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" class="size-full object-cover transition group-hover:scale-105">
        @else
            <x-site.placeholder :text="$product->name" />
        @endif
        @if (! $product->isInStock())
            <flux:badge color="zinc" size="sm" class="absolute start-3 top-3">{{ __('Sold out') }}</flux:badge>
        @elseif ($product->isOnSale())
            <flux:badge color="red" size="sm" class="absolute start-3 top-3">{{ __('Sale') }}</flux:badge>
        @endif
    </a>
    <h3 class="mt-3 font-medium text-zinc-900 dark:text-white">
        <a href="{{ route('shop.product', $product) }}" wire:navigate class="hover:underline">{{ $product->name }}</a>
    </h3>
    <x-site.price :product="$product" class="mt-1" />
</article>

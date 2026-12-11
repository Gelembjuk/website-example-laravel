@props(['product'])

<p {{ $attributes->class('flex items-baseline gap-2') }}>
    <span class="font-semibold text-zinc-900 dark:text-white">{{ $product->formattedPrice() }}</span>
    @if ($product->isOnSale())
        <span class="text-sm text-zinc-500 line-through">{{ $product->formattedCompareAtPrice() }}</span>
    @endif
</p>

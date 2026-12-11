<a href="{{ route('cart') }}" wire:navigate class="relative rounded-md p-2 text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
    <span class="sr-only">{{ trans_choice('Cart, :count item|Cart, :count items', $count) }}</span>
    <flux:icon.shopping-bag />
    @if ($count > 0)
        <span class="absolute -end-0.5 -top-0.5 flex size-5 items-center justify-center rounded-full bg-accent text-xs font-semibold text-accent-foreground" aria-hidden="true">{{ $count }}</span>
    @endif
</a>

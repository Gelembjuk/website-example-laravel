<div>
    <x-site.page-header :title="__('Shop')" />

    <x-site.container class="py-10">
        <div class="grid gap-4 sm:grid-cols-[1fr_auto_auto]">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search products...')" :aria-label="__('Search')" clearable />

            <flux:select wire:model.live="category" :aria-label="__('Category')">
                <flux:select.option value="">{{ __('All categories') }}</flux:select.option>
                @foreach ($this->categories as $item)
                    <flux:select.option :value="$item->slug">{{ $item->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="sort" :aria-label="__('Sort by')">
                <flux:select.option value="newest">{{ __('Newest') }}</flux:select.option>
                <flux:select.option value="price_asc">{{ __('Price: low to high') }}</flux:select.option>
                <flux:select.option value="price_desc">{{ __('Price: high to low') }}</flux:select.option>
                <flux:select.option value="name">{{ __('Name') }}</flux:select.option>
            </flux:select>
        </div>

        <div class="mt-8" wire:loading.class="opacity-50">
            @if ($this->products->isEmpty())
                <p class="py-16 text-center text-zinc-600 dark:text-zinc-400">{{ __('No products match your search.') }}</p>
            @else
                <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($this->products as $product)
                        <x-site.product-card :product="$product" wire:key="product-{{ $product->id }}" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $this->products->links() }}</div>
            @endif
        </div>
    </x-site.container>
</div>

<x-layouts::site
    :title="$product->name"
    :description="\Illuminate\Support\Str::limit(strip_tags($product->descriptionHtml()), 160)"
    :image="$product->imageUrl()"
    type="product"
>
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $product->name,
                'sku' => $product->sku,
                'image' => $product->imageUrl(),
                'offers' => [
                    '@type' => 'Offer',
                    'price' => number_format($product->price / 100, 2, '.', ''),
                    'priceCurrency' => config('shop.currency'),
                    'availability' => $product->isInStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'url' => route('shop.product', $product),
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <x-site.container class="py-10">
        <nav class="text-sm text-zinc-500" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('shop.index') }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ __('Shop') }}</a>
            @if ($product->category)
                <span aria-hidden="true"> / </span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ $product->category->name }}</a>
            @endif
        </nav>

        <div class="mt-6 grid gap-10 md:grid-cols-2">
            <div class="aspect-square overflow-hidden rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="size-full object-cover">
                @else
                    <x-site.placeholder :text="$product->name" />
                @endif
            </div>

            <div>
                @unless ($product->is_active)
                    <flux:badge color="amber" class="mb-4">{{ __('Hidden - only administrators see this product') }}</flux:badge>
                @endunless
                <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">{{ $product->name }}</h1>
                <x-site.price :product="$product" class="mt-4 text-xl" />
                <p class="mt-2 text-sm text-zinc-500">
                    @if ($product->isInStock())
                        {{ trans_choice(':count in stock|:count in stock', $product->stock) }}
                    @else
                        {{ __('Sold out') }}
                    @endif
                    &middot; {{ __('SKU') }} {{ $product->sku }}
                </p>

                <div class="mt-8">
                    <livewire:shop.add-to-cart :product="$product" :with-quantity="true" />
                </div>

                @if ($product->description)
                    <x-site.prose :html="$product->descriptionHtml()" class="mt-10" />
                @endif
            </div>
        </div>
    </x-site.container>

    @if ($related->isNotEmpty())
        <section class="border-t border-zinc-200 py-12 dark:border-zinc-800">
            <x-site.container>
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">{{ __('You may also like') }}</h2>
                <div class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-site.product-card :product="$item" />
                    @endforeach
                </div>
            </x-site.container>
        </section>
    @endif
</x-layouts::site>

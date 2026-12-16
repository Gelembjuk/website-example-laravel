<x-layouts::site>
    <section class="border-b border-zinc-200 bg-gradient-to-b from-zinc-50 to-white py-16 sm:py-24 dark:border-zinc-800 dark:from-zinc-950 dark:to-zinc-900">
        <x-site.container class="grid items-center gap-10 md:grid-cols-2">
            <div class="text-center md:text-start">
                <h1 class="text-4xl font-semibold tracking-tight text-zinc-900 sm:text-5xl dark:text-white">{{ config('app.name') }}</h1>
                <p class="mt-6 text-lg text-zinc-600 dark:text-zinc-400">{{ config('site.tagline') }}</p>
                <div class="mt-10 flex flex-wrap justify-center gap-3 md:justify-start">
                    @if (config('site.modules.shop'))
                        <flux:button variant="primary" :href="route('shop.index')" wire:navigate>{{ __('Visit the shop') }}</flux:button>
                    @endif
                    @if (config('site.modules.blog'))
                        <flux:button :href="route('blog.index')" wire:navigate>{{ __('Read the blog') }}</flux:button>
                    @endif
                </div>
            </div>
            {{-- The demo picture: replace public/images/hero.svg with a photo of the real business. --}}
            <img src="{{ asset('images/hero.svg') }}" alt="" width="420" height="320" class="mx-auto w-full max-w-sm md:max-w-md">
        </x-site.container>
    </section>

    @if ($products->isNotEmpty())
        <section class="py-16">
            <x-site.container>
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-2xl font-semibold text-zinc-900 dark:text-white">{{ __('Featured products') }}</h2>
                    <a href="{{ route('shop.index') }}" wire:navigate class="text-sm font-medium hover:underline">{{ __('All products') }} &rarr;</a>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-6 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-site.product-card :product="$product" />
                    @endforeach
                </div>
            </x-site.container>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="py-16">
            <x-site.container>
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-2xl font-semibold text-zinc-900 dark:text-white">{{ __('From the blog') }}</h2>
                    <a href="{{ route('blog.index') }}" wire:navigate class="text-sm font-medium hover:underline">{{ __('All posts') }} &rarr;</a>
                </div>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-site.post-card :post="$post" />
                    @endforeach
                </div>
            </x-site.container>
        </section>
    @endif
</x-layouts::site>

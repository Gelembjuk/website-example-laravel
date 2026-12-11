@props(['navigation'])

@php
    $links = collect([
        config('site.modules.shop') ? ['label' => __('Shop'), 'url' => route('shop.index'), 'active' => request()->routeIs('shop.*')] : null,
        config('site.modules.blog') ? ['label' => __('Blog'), 'url' => route('blog.index'), 'active' => request()->routeIs('blog.*')] : null,
        ...$navigation->where('menu', true)->map(fn (array $page): array => [
            'label' => $page['title'],
            'url' => route('pages.show', $page['slug']),
            'active' => request()->is($page['slug']),
        ]),
        config('site.modules.contact') ? ['label' => __('Contact'), 'url' => route('contact'), 'active' => request()->routeIs('contact')] : null,
    ])->filter();
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/90">
    <x-site.container class="flex h-16 items-center gap-6">
        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 font-semibold text-zinc-900 dark:text-white">
            <span class="flex size-8 items-center justify-center rounded-md bg-accent text-accent-foreground">
                <x-app-logo-icon class="size-5" />
            </span>
            {{ config('app.name') }}
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="{{ __('Main') }}">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" wire:navigate
                   @class([
                       'rounded-md px-3 py-2 text-sm font-medium transition',
                       'bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-white' => $link['active'],
                       'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' => ! $link['active'],
                   ])
                   @if ($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ms-auto flex items-center gap-2">
            @if (config('site.modules.shop'))
                <livewire:shop.cart-counter />
            @endif

            @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:button variant="ghost" size="sm" icon:trailing="chevron-down">{{ auth()->user()->name }}</flux:button>
                    <flux:menu>
                        <flux:menu.item :href="route('dashboard')" icon="user" wire:navigate>{{ __('My account') }}</flux:menu.item>
                        @if (config('site.modules.shop'))
                            <flux:menu.item :href="route('account.orders.index')" icon="shopping-bag" wire:navigate>{{ __('My orders') }}</flux:menu.item>
                        @endif
                        @if (auth()->user()->is_admin)
                            <flux:menu.item href="/admin" icon="cog-6-tooth">{{ __('Admin panel') }}</flux:menu.item>
                        @endif
                        <flux:menu.separator />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle">{{ __('Log out') }}</flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <flux:button variant="ghost" size="sm" :href="route('login')" wire:navigate class="max-md:hidden">{{ __('Log in') }}</flux:button>
            @endauth

            <button type="button" class="rounded-md p-2 md:hidden" x-on:click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu">
                <span class="sr-only">{{ __('Menu') }}</span>
                <flux:icon.bars-3 x-show="! open" />
                <flux:icon.x-mark x-show="open" x-cloak />
            </button>
        </div>
    </x-site.container>

    <nav id="mobile-menu" x-show="open" x-cloak x-transition class="border-t border-zinc-200 md:hidden dark:border-zinc-800" aria-label="{{ __('Main') }}">
        <x-site.container class="flex flex-col py-3">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" wire:navigate class="rounded-md px-3 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">{{ $link['label'] }}</a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" wire:navigate class="rounded-md px-3 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">{{ __('Log in') }}</a>
            @endguest
        </x-site.container>
    </nav>
</header>

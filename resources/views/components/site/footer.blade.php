@props(['navigation'])

<footer class="mt-24 border-t border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950">
    <x-site.container class="grid gap-8 py-12 sm:grid-cols-3">
        <div>
            <p class="font-semibold text-zinc-900 dark:text-white">{{ config('app.name') }}</p>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ config('site.tagline') }}</p>
        </div>

        <nav aria-label="{{ __('Footer') }}">
            <ul class="space-y-2 text-sm">
                @foreach ($navigation->where('footer', true) as $page)
                    <li><a href="{{ route('pages.show', $page['slug']) }}" wire:navigate class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">{{ $page['title'] }}</a></li>
                @endforeach
                @if (config('site.modules.contact'))
                    <li><a href="{{ route('contact') }}" wire:navigate class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">{{ __('Contact') }}</a></li>
                @endif
            </ul>
        </nav>

        <div class="text-sm text-zinc-600 sm:text-end dark:text-zinc-400">
            @if (config('site.modules.blog'))
                <a href="{{ route('blog.feed') }}" class="inline-flex items-center gap-1 hover:text-zinc-900 dark:hover:text-white">
                    <flux:icon.rss variant="micro" /> {{ __('RSS feed') }}
                </a>
            @endif
            <p class="mt-2">&copy; {{ now()->year }} {{ config('app.name') }}</p>
        </div>
    </x-site.container>
</footer>

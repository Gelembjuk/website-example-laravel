@props(['title', 'subtitle' => null])

<div class="border-b border-zinc-200 bg-zinc-50 py-12 dark:border-zinc-800 dark:bg-zinc-950">
    <x-site.container>
        {{ $before ?? '' }}
        <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 max-w-2xl text-lg text-zinc-600 dark:text-zinc-400">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </x-site.container>
</div>

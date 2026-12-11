<x-layouts::site
    :title="$category ? $category->name.' - '.__('Blog') : __('Blog')"
    :description="$category?->description"
>
    <x-site.page-header :title="$category ? $category->name : __('Blog')" :subtitle="$category?->description">
        @if ($categories->isNotEmpty())
            <nav class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('Categories') }}">
                <a href="{{ route('blog.index') }}" wire:navigate @class([
                    'rounded-full border px-3 py-1 text-sm',
                    'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-900' => ! $category,
                    'border-zinc-300 hover:border-zinc-900 dark:border-zinc-700' => (bool) $category,
                ])>{{ __('All') }}</a>
                @foreach ($categories as $item)
                    <a href="{{ route('blog.category', $item) }}" wire:navigate @class([
                        'rounded-full border px-3 py-1 text-sm',
                        'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-900' => $category?->is($item),
                        'border-zinc-300 hover:border-zinc-900 dark:border-zinc-700' => ! $category?->is($item),
                    ])>{{ $item->name }}</a>
                @endforeach
            </nav>
        @endif
    </x-site.page-header>

    <x-site.container class="py-12">
        @if ($posts->isEmpty())
            <p class="text-zinc-600 dark:text-zinc-400">{{ __('No posts yet.') }}</p>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-site.post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </x-site.container>
</x-layouts::site>

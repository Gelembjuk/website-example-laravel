<x-layouts::site
    :title="$post->title"
    :description="$post->meta_description ?? $post->summary()"
    :image="$post->coverImageUrl()"
    type="article"
>
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => $post->title,
                'datePublished' => $post->published_at?->toIso8601String(),
                'dateModified' => $post->updated_at?->toIso8601String(),
                'author' => ['@type' => 'Person', 'name' => $post->author->name],
                'image' => $post->coverImageUrl(),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <article>
        <x-site.page-header :title="$post->title">
            <x-slot:before>
                <a href="{{ route('blog.index') }}" wire:navigate class="mb-4 inline-block text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-white">&larr; {{ __('Blog') }}</a>
            </x-slot:before>
            <p class="mt-4 flex flex-wrap items-center gap-x-2 text-sm text-zinc-500">
                <span>{{ $post->author->name }}</span>
                <span aria-hidden="true">&middot;</span>
                @if ($post->published_at)
                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->isoFormat('LL') }}</time>
                @else
                    <flux:badge color="amber" size="sm">{{ __('Draft') }}</flux:badge>
                @endif
                <span aria-hidden="true">&middot;</span>
                <span>{{ trans_choice(':count min read|:count min read', $post->readingMinutes()) }}</span>
                @if ($post->category)
                    <span aria-hidden="true">&middot;</span>
                    <a href="{{ route('blog.category', $post->category) }}" wire:navigate class="hover:underline">{{ $post->category->name }}</a>
                @endif
            </p>
        </x-site.page-header>

        <x-site.container class="max-w-3xl py-12">
            @if ($post->coverImageUrl())
                <img src="{{ $post->coverImageUrl() }}" alt="" class="mb-10 w-full rounded-xl">
            @endif
            <x-site.prose :html="$post->bodyHtml()" />
        </x-site.container>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-zinc-200 py-12 dark:border-zinc-800">
            <x-site.container>
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">{{ __('Read next') }}</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $item)
                        <x-site.post-card :post="$item" />
                    @endforeach
                </div>
            </x-site.container>
        </section>
    @endif
</x-layouts::site>

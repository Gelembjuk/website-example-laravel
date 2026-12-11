@props(['post'])

<article class="group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
    <a href="{{ route('blog.show', $post) }}" wire:navigate class="block aspect-[16/9] overflow-hidden bg-zinc-100 dark:bg-zinc-800">
        @if ($post->coverImageUrl())
            <img src="{{ $post->coverImageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition group-hover:scale-105">
        @else
            <x-site.placeholder :text="$post->title" />
        @endif
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-xs text-zinc-500">
            @if ($post->category)
                <a href="{{ route('blog.category', $post->category) }}" wire:navigate class="font-medium uppercase tracking-wide hover:text-zinc-900 dark:hover:text-white">{{ $post->category->name }}</a>
                <span aria-hidden="true">&middot;</span>
            @endif
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->isoFormat('LL') }}</time>
        </div>
        <h3 class="mt-2 text-lg font-semibold text-zinc-900 dark:text-white">
            <a href="{{ route('blog.show', $post) }}" wire:navigate class="hover:underline">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm text-zinc-600 dark:text-zinc-400">{{ $post->summary() }}</p>
    </div>
</article>

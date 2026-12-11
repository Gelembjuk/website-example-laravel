{{-- Renders HTML produced from Markdown (already sanitised: raw HTML is stripped). --}}
@props(['html'])

<div {{ $attributes->class('prose prose-zinc max-w-none dark:prose-invert prose-a:text-accent-content prose-img:rounded-lg') }}>
    {!! $html !!}
</div>

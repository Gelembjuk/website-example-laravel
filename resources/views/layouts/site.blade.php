{{--
    The public site's layout: header, footer and SEO tags.
    Blade pages use it as <x-layouts::site :title="..." :description="...">,
    Livewire pages with #[Layout('layouts::site')].
--}}
@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
])

@php
    $navigation = \App\Models\Page::navigation();
    $metaDescription = \Illuminate\Support\Str::limit($description ?? config('site.description'), 160);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')

        <meta name="description" content="{{ $metaDescription }}">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:type" content="{{ $type }}">
        <meta property="og:title" content="{{ $title ?? config('app.name') }}">
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        @if ($image)
            <meta property="og:image" content="{{ $image }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif

        @if (config('site.modules.blog'))
            <link rel="alternate" type="application/rss+xml" title="{{ config('app.name') }}" href="{{ route('blog.feed') }}">
        @endif

        {{ $head ?? '' }}
    </head>
    <body class="flex min-h-screen flex-col bg-white text-zinc-800 antialiased dark:bg-zinc-900 dark:text-zinc-200">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2 focus:shadow">
            {{ __('Skip to content') }}
        </a>

        <x-site.header :navigation="$navigation" />

        <main id="main" class="flex-1">
            {{ $slot }}
        </main>

        <x-site.footer :navigation="$navigation" />

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

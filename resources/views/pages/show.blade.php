<x-layouts::site :title="$page->title" :description="$page->meta_description">
    <x-site.page-header :title="$page->title">
        @unless ($page->is_published)
            <flux:badge color="amber" class="mt-4">{{ __('Draft - only administrators see this page') }}</flux:badge>
        @endunless
    </x-site.page-header>

    <x-site.container class="max-w-3xl py-12">
        <x-site.prose :html="$page->bodyHtml()" />
    </x-site.container>
</x-layouts::site>

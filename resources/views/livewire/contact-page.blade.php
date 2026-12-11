<div>
    <x-site.page-header :title="__('Contact')" :subtitle="__('Questions, ideas, feedback - write to us and we will answer by email.')" />

    <x-site.container class="max-w-2xl py-12">
        @if ($sent)
            <flux:callout variant="success" icon="check-circle" :heading="__('Thank you! Your message has been sent.')">
                <flux:callout.text>{{ __('We usually answer within one or two working days.') }}</flux:callout.text>
            </flux:callout>
        @else
            <form wire:submit="send" class="space-y-6">
                <div class="grid gap-6 sm:grid-cols-2">
                    <flux:input wire:model="form.name" :label="__('Name')" autocomplete="name" required />
                    <flux:input wire:model="form.email" type="email" :label="__('Email')" autocomplete="email" required />
                </div>
                <flux:input wire:model="form.subject" :label="__('Subject (optional)')" />
                <flux:textarea wire:model="form.message" :label="__('Message')" rows="6" required />

                {{-- Honeypot: invisible to people, tempting to bots. --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website <input type="text" wire:model="form.website" tabindex="-1" autocomplete="off"></label>
                </div>

                <flux:button type="submit" variant="primary">{{ __('Send message') }}</flux:button>
            </form>
        @endif
    </x-site.container>
</div>

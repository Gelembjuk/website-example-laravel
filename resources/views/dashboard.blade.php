<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-8">
        <div>
            <flux:heading size="xl" level="1">{{ __('Hello, :name!', ['name' => auth()->user()->name]) }}</flux:heading>
            <flux:text class="mt-2">{{ __('This is your account. Change your name, password and two-factor login in Settings.') }}</flux:text>
        </div>

        @if (config('site.modules.shop'))
            @php($orders = auth()->user()->orders()->latest()->limit(5)->get())
            <div>
                <flux:heading size="lg" level="2">{{ __('Recent orders') }}</flux:heading>
                @if ($orders->isEmpty())
                    <flux:text class="mt-2">{{ __('You have not ordered anything yet.') }}
                        <flux:link :href="route('shop.index')" wire:navigate>{{ __('Visit the shop') }}</flux:link>
                    </flux:text>
                @else
                    @include('account.orders.partials.table', ['orders' => $orders])
                @endif
            </div>
        @endif
    </div>
</x-layouts::app>

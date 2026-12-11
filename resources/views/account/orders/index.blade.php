<x-layouts::app :title="__('My orders')">
    <flux:heading size="xl" level="1">{{ __('My orders') }}</flux:heading>

    @if ($orders->isEmpty())
        <flux:text class="mt-4">{{ __('You have not ordered anything yet.') }}</flux:text>
    @else
        @include('account.orders.partials.table', ['orders' => $orders])
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</x-layouts::app>

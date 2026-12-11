<x-layouts::site :title="__('Order :number', ['number' => $order->number])">
    <x-site.container class="max-w-2xl py-16">
        @if ($cancelled && ! $order->isPaid())
            <flux:callout variant="warning" icon="exclamation-triangle" :heading="__('The payment was cancelled')">
                <flux:callout.text>{{ __('Your order :number is saved but not paid. Contact us if you want to complete it.', ['number' => $order->number]) }}</flux:callout.text>
            </flux:callout>
        @else
            <div class="text-center">
                <flux:icon.check-circle class="mx-auto size-12 text-green-600" />
                <h1 class="mt-4 text-3xl font-semibold text-zinc-900 dark:text-white">{{ __('Thank you for your order!') }}</h1>
                <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ __('Order :number. A confirmation is on its way to :email.', ['number' => $order->number, 'email' => $order->customer_email]) }}</p>
            </div>
        @endif

        @if ($order->payment_method === \App\Enums\PaymentMethod::BankTransfer && ! $order->isPaid())
            <div class="mt-10 rounded-xl border border-zinc-200 p-6 dark:border-zinc-800">
                <h2 class="font-semibold text-zinc-900 dark:text-white">{{ __('Please pay by bank transfer') }}</h2>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Use your order number :number as the payment reference.', ['number' => $order->number]) }}</p>
                <p class="mt-4 whitespace-pre-line font-mono text-sm">{{ config('shop.payments.bank_transfer.details') }}</p>
                <p class="mt-4 font-semibold">{{ __('Amount') }}: {{ $order->money($order->total) }}</p>
            </div>
        @endif

        <x-site.order-summary :order="$order" class="mt-10" />

        <div class="mt-10 text-center">
            <flux:button :href="route('shop.index')" wire:navigate>{{ __('Continue shopping') }}</flux:button>
        </div>
    </x-site.container>
</x-layouts::site>

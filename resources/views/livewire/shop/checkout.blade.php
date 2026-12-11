<div>
    <x-site.page-header :title="__('Checkout')" />

    <x-site.container class="py-10">
        <form wire:submit="placeOrder" class="grid gap-10 lg:grid-cols-[1fr_22rem]">
            <div class="space-y-8">
                @error('cart')
                    <flux:callout variant="danger" icon="exclamation-triangle" :heading="$message" />
                @enderror

                <fieldset class="space-y-4">
                    <legend class="text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Contact') }}</legend>
                    <flux:input wire:model="form.name" :label="__('Full name')" autocomplete="name" required />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:input wire:model="form.email" type="email" :label="__('Email')" autocomplete="email" required />
                        <flux:input wire:model="form.phone" type="tel" :label="__('Phone (optional)')" autocomplete="tel" />
                    </div>
                </fieldset>

                <fieldset class="space-y-4">
                    <legend class="text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Delivery address') }}</legend>
                    <flux:input wire:model="form.address" :label="__('Street and number')" autocomplete="street-address" required />
                    <div class="grid gap-4 sm:grid-cols-3">
                        <flux:input wire:model="form.postcode" :label="__('Postcode')" autocomplete="postal-code" required />
                        <flux:input wire:model="form.city" :label="__('City')" autocomplete="address-level2" class="sm:col-span-2" required />
                    </div>
                    <flux:select wire:model="form.country" :label="__('Country')" autocomplete="country">
                        @foreach ($countries as $code)
                            <flux:select.option :value="$code">{{ \Locale::getDisplayRegion('-'.$code, app()->getLocale()) }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:textarea wire:model="form.notes" :label="__('Notes for the order (optional)')" rows="3" />
                </fieldset>

                <fieldset class="space-y-4">
                    <legend class="text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Payment') }}</legend>
                    <flux:radio.group wire:model="form.paymentMethod" variant="cards" class="flex-col">
                        @foreach ($paymentMethods as $method)
                            <flux:radio :value="$method->value" :label="$method->getLabel()" :description="$method->description()" />
                        @endforeach
                    </flux:radio.group>
                    <flux:error name="form.paymentMethod" />
                </fieldset>
            </div>

            <aside class="h-fit rounded-xl border border-zinc-200 p-6 dark:border-zinc-800">
                <h2 class="font-semibold text-zinc-900 dark:text-white">{{ __('Your order') }}</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($lines as $line)
                        <li class="flex justify-between gap-4">
                            <span>{{ $line->product->name }} &times; {{ $line->quantity }}</span>
                            <span>{{ \App\Support\Money::format($line->total()) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-4 space-y-2 border-t border-zinc-200 pt-4 text-sm dark:border-zinc-800">
                    <div class="flex justify-between"><dt>{{ __('Shipping') }}</dt><dd>{{ $totals->shipping === 0 ? __('Free') : \App\Support\Money::format($totals->shipping) }}</dd></div>
                    <div class="flex justify-between text-base font-semibold"><dt>{{ __('Total') }}</dt><dd>{{ \App\Support\Money::format($totals->total()) }}</dd></div>
                </dl>
                <flux:button type="submit" variant="primary" class="mt-6 w-full">{{ __('Place order') }}</flux:button>
                <p class="mt-3 text-xs text-zinc-500">{{ __('By placing the order you agree to our terms.') }}</p>
            </aside>
        </form>
    </x-site.container>
</div>

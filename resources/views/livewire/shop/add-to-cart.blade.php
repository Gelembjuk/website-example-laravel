<form wire:submit="add" class="flex items-end gap-3">
    @if ($inStock)
        @if ($withQuantity)
            <flux:field class="w-24">
                <flux:label>{{ __('Quantity') }}</flux:label>
                <flux:input type="number" min="1" max="20" wire:model="quantity" />
            </flux:field>
        @endif
        <flux:button type="submit" variant="primary" icon="shopping-bag">{{ __('Add to cart') }}</flux:button>
    @else
        <flux:button disabled>{{ __('Sold out') }}</flux:button>
    @endif
    <flux:error name="quantity" />
</form>

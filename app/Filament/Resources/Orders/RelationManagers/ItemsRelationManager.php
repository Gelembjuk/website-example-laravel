<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Models\Order;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * The lines of an order. Read-only: what was bought does not change.
 */
class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        /** @var Order $order */
        $order = $this->getOwnerRecord();

        return $table
            ->recordTitleAttribute('product_name')
            ->paginated(false)
            ->columns([
                TextColumn::make('product_name')->label(__('Product')),
                TextColumn::make('product_sku')->label(__('SKU'))->color('gray'),
                TextColumn::make('unit_price')->label(__('Price'))->money($order->currency, divideBy: 100),
                TextColumn::make('quantity')->label(__('Qty')),
                TextColumn::make('line_total')->label(__('Total'))->money($order->currency, divideBy: 100),
            ]);
    }
}

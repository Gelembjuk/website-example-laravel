<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->columns([
                ImageColumn::make('image')->disk('public')->label('')->square(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('sku')->label(__('SKU'))->searchable()->color('gray')->toggleable(),
                TextColumn::make('category.name')->label(__('Category'))->badge()->color('gray'),
                TextColumn::make('price')->money(config('shop.currency'), divideBy: 100)->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state < 5 => 'warning',
                        default => 'success',
                    }),
                ToggleColumn::make('is_active')->label(__('On sale')),
            ])
            ->filters([
                SelectFilter::make('category')->relationship('category', 'name'),
                TernaryFilter::make('is_active')->label(__('On sale')),
                Filter::make('low_stock')
                    ->label(__('Low stock (under 5)'))
                    ->query(fn (Builder $query): Builder => $query->where('stock', '<', 5)),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('hide')
                        ->label(__('Take off sale'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->toQuery()->update(['is_active' => false])),
                    // Products with orders can be deleted: order lines keep a copy of name and price.
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

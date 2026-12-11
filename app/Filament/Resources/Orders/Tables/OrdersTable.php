<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')->searchable()->weight('medium'),
                TextColumn::make('created_at')->label(__('Placed'))->since()->sortable(),
                TextColumn::make('customer_name')->label(__('Customer'))->searchable()
                    ->description(fn (Order $record): string => $record->customer_email),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('payment_status')->label(__('Payment'))->badge(),
                TextColumn::make('total')->money(fn (Order $record): string => $record->currency, divideBy: 100)->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')->label(__('Payment'))->options(PaymentStatus::class),
                SelectFilter::make('status')->options(OrderStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('Order'))->columns(2)->schema([
                    TextEntry::make('number')->copyable(),
                    TextEntry::make('created_at')->label(__('Placed'))->dateTime(),
                    TextEntry::make('status')->badge(),
                    TextEntry::make('payment_status')->badge(),
                    TextEntry::make('payment_method'),
                    TextEntry::make('paid_at')->dateTime()->placeholder('-'),
                    TextEntry::make('payment_reference')->placeholder('-')->copyable()->columnSpanFull(),
                ])->columnSpan(2),

                Section::make(__('Totals'))->schema([
                    TextEntry::make('subtotal')->money(fn (Order $record): string => $record->currency, divideBy: 100),
                    TextEntry::make('shipping_total')->label(__('Shipping'))->money(fn (Order $record): string => $record->currency, divideBy: 100),
                    TextEntry::make('total')->money(fn (Order $record): string => $record->currency, divideBy: 100)->weight('bold'),
                ])->columnSpan(1),

                Section::make(__('Customer'))->columns(2)->schema([
                    TextEntry::make('customer_name')->label(__('Name')),
                    TextEntry::make('customer_email')->label(__('Email'))->copyable(),
                    TextEntry::make('customer_phone')->label(__('Phone'))->placeholder('-'),
                    TextEntry::make('user.email')->label(__('Account'))->placeholder(__('Guest')),
                    TextEntry::make('notes')->placeholder('-')->columnSpanFull(),
                ])->columnSpan(2),

                Section::make(__('Delivery address'))->schema([
                    TextEntry::make('shipping_address')
                        ->hiddenLabel()
                        ->formatStateUsing(fn (Order $record): string => "{$record->shipping_address}\n{$record->shipping_postcode} {$record->shipping_city}\n{$record->shipping_country}")
                        ->extraAttributes(['class' => 'whitespace-pre-line']),
                ])->columnSpan(1),
            ]);
    }
}

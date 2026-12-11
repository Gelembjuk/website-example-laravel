<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) config('site.modules.shop');
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Latest orders'))
            ->query(Order::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('number'),
                TextColumn::make('created_at')->label(__('Placed'))->since(),
                TextColumn::make('customer_name')->label(__('Customer')),
                TextColumn::make('status')->badge(),
                TextColumn::make('payment_status')->label(__('Payment'))->badge(),
                TextColumn::make('total')->money(fn (Order $record): string => $record->currency, divideBy: 100),
            ])
            ->recordActions([
                ViewAction::make()->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}

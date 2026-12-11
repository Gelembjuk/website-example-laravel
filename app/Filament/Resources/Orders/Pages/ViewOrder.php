<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Actions\Shop\MarkOrderPaid;
use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

/**
 * @property Order $record
 */
class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markPaid')
                ->label(__('Mark as paid'))
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success')
                ->visible(fn (): bool => ! $this->record->isPaid())
                ->requiresConfirmation()
                ->modalDescription(__('Use this when the bank transfer has arrived. The customer gets an email.'))
                ->action(function (MarkOrderPaid $markOrderPaid): void {
                    $markOrderPaid->handle($this->record);
                    Notification::make()->title(__('Order marked as paid'))->success()->send();
                }),

            Action::make('changeStatus')
                ->label(__('Change status'))
                ->icon(Heroicon::OutlinedArrowPath)
                ->fillForm(fn (): array => ['status' => $this->record->status])
                ->schema([
                    Select::make('status')->options(OrderStatus::class)->required(),
                ])
                ->action(function (array $data): void {
                    $this->record->update(['status' => $data['status']]);
                    Notification::make()->title(__('Status changed'))->success()->send();
                }),
        ];
    }
}

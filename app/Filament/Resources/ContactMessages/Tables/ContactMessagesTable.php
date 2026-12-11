<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()
                    ->weight(fn (ContactMessage $record): ?FontWeight => $record->read_at ? null : FontWeight::Bold)
                    ->description(fn (ContactMessage $record): string => $record->email),
                TextColumn::make('subject')->placeholder(__('(no subject)'))->limit(50)->searchable(),
                TextColumn::make('message')->limit(80)->color('gray')->searchable(),
                TextColumn::make('created_at')->label(__('Received'))->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label(__('Read'))->nullable(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()->sortable()
                    ->description(fn (User $record): string => $record->email),
                IconColumn::make('is_admin')->boolean()->label(__('Admin')),
                IconColumn::make('email_verified_at')->label(__('Verified'))
                    ->boolean()
                    ->state(fn (User $record): bool => $record->email_verified_at !== null),
                TextColumn::make('orders_count')->counts('orders')->label(__('Orders'))->sortable(),
                TextColumn::make('created_at')->label(__('Joined'))->date()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_admin')->label(__('Admin')),
            ])
            ->recordActions([
                EditAction::make(),
                // is_admin is not mass-assignable on purpose, so it is set with forceFill() here.
                Action::make('toggleAdmin')
                    ->label(fn (User $record): string => $record->is_admin ? __('Revoke admin') : __('Make admin'))
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->color(fn (User $record): string => $record->is_admin ? 'danger' : 'gray')
                    ->requiresConfirmation()
                    ->hidden(fn (User $record): bool => $record->is(Auth::user()))
                    ->action(fn (User $record) => $record->forceFill(['is_admin' => ! $record->is_admin])->save()),
                DeleteAction::make()
                    // Never delete yourself, nor an author: their posts would lose their author.
                    ->hidden(fn (User $record): bool => $record->is(Auth::user()) || $record->posts()->exists()),
            ]);
    }
}

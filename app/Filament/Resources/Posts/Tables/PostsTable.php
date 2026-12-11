<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['author', 'category']))
            ->columns([
                ImageColumn::make('cover_image')->disk('public')->label('')->square(),
                TextColumn::make('title')->searchable()->sortable()->limit(60),
                TextColumn::make('category.name')->label(__('Category'))->badge()->color('gray'),
                TextColumn::make('author.name')->label(__('Author'))->toggleable(),
                TextColumn::make('published_at')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (Post $record): string => match (true) {
                        $record->published_at === null => __('Draft'),
                        $record->published_at->isFuture() => __('Scheduled'),
                        default => __('Published'),
                    })
                    ->color(fn (Post $record): string => match (true) {
                        $record->published_at === null => 'gray',
                        $record->published_at->isFuture() => 'warning',
                        default => 'success',
                    })
                    ->placeholder(__('Draft'))
                    ->sortable(),
                TextColumn::make('updated_at')->since()->sortable()->label(__('Updated'))->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('published_at')
                    ->label(__('Published'))
                    ->nullable(),
                SelectFilter::make('category')->relationship('category', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

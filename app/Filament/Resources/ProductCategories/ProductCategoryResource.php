<?php

namespace App\Filament\Resources\ProductCategories;

use App\Filament\Concerns\BelongsToModule;
use App\Filament\NavigationGroup;
use App\Filament\Resources\ProductCategories\Pages\ManageProductCategories;
use App\Filament\Support\SlugFields;
use App\Models\ProductCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * A "simple" resource: one page, create and edit happen in a modal.
 */
class ProductCategoryResource extends Resource
{
    use BelongsToModule;

    protected static string $module = 'shop';

    protected static ?string $model = ProductCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Shop;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                ...SlugFields::make('name'),
                Textarea::make('description')->maxLength(500)->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug')->color('gray'),
                TextColumn::make('products_count')->counts('products')->label(__('Products'))->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                // Deleting a category keeps its products: they just lose the category.
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageProductCategories::route('/'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\MoneyInput;
use App\Filament\Support\SlugFields;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make([
                        ...SlugFields::make('name'),
                        MarkdownEditor::make('description')
                            ->disableToolbarButtons(['attachFiles']),
                    ]),
                    Section::make(__('Price and stock'))->columns(2)->schema([
                        MoneyInput::make('price')->required(),
                        MoneyInput::make('compare_at_price')
                            ->label(__('Old price'))
                            ->helperText(__('Shown crossed out next to the price. Leave empty when not on sale.'))
                            ->gt('price'),
                        TextInput::make('sku')
                            ->label(__('SKU'))
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        TextInput::make('stock')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                    ]),
                ])->columnSpan(2),

                Group::make([
                    Section::make(__('Visibility'))->schema([
                        Toggle::make('is_active')->label(__('On sale in the shop'))->default(true),
                        Toggle::make('is_featured')->label(__('Featured on the home page')),
                        Select::make('product_category_id')
                            ->label(__('Category'))
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                    ]),
                    Section::make(__('Image'))->schema([
                        FileUpload::make('image')
                            ->hiddenLabel()
                            ->image()
                            ->imageEditor()
                            ->imageAspectRatio('1:1')
                            ->disk('public')
                            ->directory('products')
                            ->maxSize(4096),
                    ]),
                ])->columnSpan(1),
            ]);
    }
}

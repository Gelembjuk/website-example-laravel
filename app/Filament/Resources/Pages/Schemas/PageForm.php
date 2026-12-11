<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\SlugFields;
use App\Models\Page;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make([
                        ...SlugFields::make('title', Page::RESERVED_SLUGS),
                        MarkdownEditor::make('body')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('pages'),
                    ]),
                ])->columnSpan(2),

                Group::make([
                    Section::make(__('Visibility'))->schema([
                        Toggle::make('is_published')->label(__('Published')),
                        Toggle::make('show_in_menu')->label(__('Show in the main menu')),
                        Toggle::make('show_in_footer')->label(__('Show in the footer')),
                        TextInput::make('sort_order')->numeric()->default(0)->label(__('Order in menus')),
                    ]),
                    Section::make(__('Search engines'))->schema([
                        Textarea::make('meta_description')
                            ->maxLength(300)
                            ->rows(3)
                            ->helperText(__('One or two sentences shown under the title in search results.')),
                    ]),
                ])->columnSpan(1),
            ]);
    }
}

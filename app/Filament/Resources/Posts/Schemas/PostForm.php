<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\SlugFields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make([
                        ...SlugFields::make('title'),
                        Textarea::make('excerpt')
                            ->rows(2)
                            ->maxLength(500)
                            ->helperText(__('A short summary for the post list. Left empty, the start of the post is used.')),
                        MarkdownEditor::make('body')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('posts'),
                    ]),
                ])->columnSpan(2),

                Group::make([
                    Section::make(__('Publishing'))->schema([
                        DateTimePicker::make('published_at')
                            ->label(__('Publish at'))
                            ->helperText(__('Empty = draft. A future date = scheduled.')),
                        Select::make('author_id')
                            ->relationship('author', 'name')
                            ->default(fn (): int|string|null => Auth::id())
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required()->maxLength(255),
                            ]),
                    ]),
                    Section::make(__('Cover image'))->schema([
                        FileUpload::make('cover_image')
                            ->hiddenLabel()
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('posts')
                            ->maxSize(4096),
                    ]),
                    Section::make(__('Search engines'))->schema([
                        Textarea::make('meta_description')->maxLength(300)->rows(3),
                    ])->collapsed(),
                ])->columnSpan(1),
            ]);
    }
}

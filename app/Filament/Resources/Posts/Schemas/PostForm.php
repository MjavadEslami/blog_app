<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Main Content')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->minLength(4)
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (callable $set, $state) {
                                $set('slug', Str::slug($state));
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->readOnly(),
                        Select::make('categories')
                            ->preload()
                            ->searchable()
                            ->columnSpanFull()
                            ->relationship('categories', 'title')
                            ->multiple(),
                        RichEditor::make('body')
                            ->columnSpanFull()
                            ->required()
                            ->fileAttachmentsDisk('public')
                    ]),
                Section::make('Meta')
                    ->schema([
                        FileUpload::make('image')->image()
                            ->disk('public'),
                        DateTimePicker::make('published_at')->nullable(),
                        Checkbox::make('featured')
                            ->default(false)
                    ])
            ]);
    }
}

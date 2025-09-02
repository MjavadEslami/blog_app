<?php

namespace App\Filament\Resources\Comments\Pages;

use App\Filament\Resources\Comments\CommentResource;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\RichEditor\Actions\LinkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditComment extends EditRecord
{
    protected static string $resource = CommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['post'] = $this->record->post;
        $data['author'] = $this->record->author;
        return $data;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(
            [
                Section::make('Post')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('post.image')
                            ->disk('public')
                            ->imageWidth(100)
                            ->imageHeight(100),
                        TextEntry::make('post.title')
                            ->words(10)
                            ->color('info')
                            ->url(fn($record) => route('filament.admin.resources.posts.edit', $record->post->id))

                    ]),
                Section::make('User')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('author.profile_photo_url')
                            ->label('Profile Image')
                            ->imageWidth(100)
                            ->imageHeight(100),
                        TextEntry::make('author.name'),
                        TextEntry::make('author.email')
                    ]),
                Section::make('Comment')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('comment')
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                    ]),
            ]
        );
    }
}

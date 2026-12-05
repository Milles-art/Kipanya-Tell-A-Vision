<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('youtube_id')
                    ->label('YouTube video ID')
                    ->required()
                    ->maxLength(40)
                    ->unique(ignoreRecord: true),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull(),
                Select::make('theme_id')
                    ->label('Theme')
                    ->relationship('theme', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('No theme'),
                Select::make('playlist_id')
                    ->label('Playlist')
                    ->relationship('playlist', 'title')
                    ->searchable()
                    ->preload()
                    ->placeholder('No playlist'),
                DateTimePicker::make('published_at')
                    ->seconds(false),
                TextInput::make('thumbnail_url')
                    ->label('Thumbnail URL')
                    ->url()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Shown on the site')
                    ->default(true),
            ]);
    }
}

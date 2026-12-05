<?php

namespace App\Filament\Resources\VideoPlaylists\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VideoPlaylistForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(180),
                TextInput::make('youtube_id')
                    ->label('YouTube playlist ID')
                    ->required()
                    ->maxLength(80)
                    ->unique(ignoreRecord: true),
                Select::make('theme_id')
                    ->label('Theme')
                    ->relationship('theme', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('No theme'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Include in automatic sync')
                    ->default(true),
            ]);
    }
}

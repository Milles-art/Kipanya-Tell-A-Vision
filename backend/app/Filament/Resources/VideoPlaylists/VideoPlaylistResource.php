<?php

namespace App\Filament\Resources\VideoPlaylists;

use App\Filament\Resources\VideoPlaylists\Pages\CreateVideoPlaylist;
use App\Filament\Resources\VideoPlaylists\Pages\EditVideoPlaylist;
use App\Filament\Resources\VideoPlaylists\Pages\ListVideoPlaylists;
use App\Filament\Resources\VideoPlaylists\Schemas\VideoPlaylistForm;
use App\Filament\Resources\VideoPlaylists\Tables\VideoPlaylistsTable;
use App\Models\Content\VideoPlaylist;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VideoPlaylistResource extends Resource
{
    protected static ?string $model = VideoPlaylist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VideoPlaylistForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VideoPlaylistsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVideoPlaylists::route('/'),
            'create' => CreateVideoPlaylist::route('/create'),
            'edit' => EditVideoPlaylist::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\VideoPlaylists\Pages;

use App\Filament\Resources\VideoPlaylists\VideoPlaylistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVideoPlaylists extends ListRecords
{
    protected static string $resource = VideoPlaylistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

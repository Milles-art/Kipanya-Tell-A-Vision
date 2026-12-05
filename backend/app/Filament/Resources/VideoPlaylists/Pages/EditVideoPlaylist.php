<?php

namespace App\Filament\Resources\VideoPlaylists\Pages;

use App\Filament\Resources\VideoPlaylists\VideoPlaylistResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVideoPlaylist extends EditRecord
{
    protected static string $resource = VideoPlaylistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

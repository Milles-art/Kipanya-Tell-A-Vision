<?php

namespace App\Filament\Resources\VideoPlaylists\Pages;

use App\Filament\Resources\VideoPlaylists\VideoPlaylistResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVideoPlaylist extends CreateRecord
{
    protected static string $resource = VideoPlaylistResource::class;
}

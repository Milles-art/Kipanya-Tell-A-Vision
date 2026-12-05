<?php

namespace App\Filament\Resources\VideoThemes\Pages;

use App\Filament\Resources\VideoThemes\VideoThemeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVideoThemes extends ListRecords
{
    protected static string $resource = VideoThemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

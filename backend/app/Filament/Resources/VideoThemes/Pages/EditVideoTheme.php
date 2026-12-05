<?php

namespace App\Filament\Resources\VideoThemes\Pages;

use App\Filament\Resources\VideoThemes\VideoThemeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVideoTheme extends EditRecord
{
    protected static string $resource = VideoThemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

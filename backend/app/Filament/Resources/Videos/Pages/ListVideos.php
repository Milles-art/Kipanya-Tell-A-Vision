<?php

namespace App\Filament\Resources\Videos\Pages;

use App\Filament\Resources\Videos\VideoResource;
use App\Services\Content\VideoIngestionService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListVideos extends ListRecords
{
    protected static string $resource = VideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncYouTube')
                ->label('Sync from YouTube')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalDescription('Pull the latest videos from every active playlist.')
                ->action(function (VideoIngestionService $ingestion): void {
                    $result = $ingestion->ingestAllActive();

                    Notification::make()
                        ->title("Sync finished: {$result['created']} new, {$result['updated']} updated")
                        ->status($result['failed'] > 0 ? 'warning' : 'success')
                        ->body($result['failed'] > 0 ? "{$result['failed']} playlist(s) failed." : null)
                        ->send();
                }),
        ];
    }
}

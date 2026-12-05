<?php

namespace App\Filament\Resources\VideoPlaylists\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VideoPlaylistsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn ($record): string => $record->youtube_id),
                TextColumn::make('theme.name')
                    ->label('Theme')
                    ->badge()
                    ->placeholder('No theme'),
                TextColumn::make('videos_count')
                    ->label('Videos')
                    ->counts('videos'),
                IconColumn::make('is_active')
                    ->label('Syncing')
                    ->boolean(),
                TextColumn::make('last_synced_at')
                    ->label('Last sync')
                    ->since()
                    ->placeholder('Never'),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

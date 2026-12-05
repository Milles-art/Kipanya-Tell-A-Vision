<?php

namespace App\Filament\Resources\Videos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class VideosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Thumbnail')
                    ->height(48)
                    ->width(86)
                    ->defaultImageUrl(fn ($record): string => 'https://i.ytimg.com/vi/'.$record->youtube_id.'/hqdefault.jpg'),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('semibold')
                    ->description(fn ($record): string => $record->youtube_id),
                TextColumn::make('theme.name')
                    ->label('Theme')
                    ->badge()
                    ->placeholder('No theme')
                    ->sortable(),
                TextColumn::make('playlist.title')
                    ->label('Playlist')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('No playlist'),
                TextColumn::make('published_at')
                    ->label('Published')
                    ->date('d M Y')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Shown')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('theme_id')
                    ->label('Theme')
                    ->relationship('theme', 'name'),
                SelectFilter::make('playlist_id')
                    ->label('Playlist')
                    ->relationship('playlist', 'title'),
                TernaryFilter::make('is_active')
                    ->label('Shown on the site'),
            ])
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

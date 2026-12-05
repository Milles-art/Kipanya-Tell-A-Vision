<?php

namespace App\Filament\Resources\VideoThemes;

use App\Filament\Resources\VideoThemes\Pages\CreateVideoTheme;
use App\Filament\Resources\VideoThemes\Pages\EditVideoTheme;
use App\Filament\Resources\VideoThemes\Pages\ListVideoThemes;
use App\Filament\Resources\VideoThemes\Schemas\VideoThemeForm;
use App\Filament\Resources\VideoThemes\Tables\VideoThemesTable;
use App\Models\Content\VideoTheme;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VideoThemeResource extends Resource
{
    protected static ?string $model = VideoTheme::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VideoThemeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VideoThemesTable::configure($table);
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
            'index' => ListVideoThemes::route('/'),
            'create' => CreateVideoTheme::route('/create'),
            'edit' => EditVideoTheme::route('/{record}/edit'),
        ];
    }
}

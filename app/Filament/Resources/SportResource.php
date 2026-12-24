<?php

namespace App\Filament\Resources;

use App\Models\Sport;

class SportResource extends EntryResource
{
    protected static ?string $model = Sport::class;

    protected static ?string $pluralModelLabel = 'Автоспорт';

    protected static ?string $modelLabel = 'публикацию';

    protected static ?string $slug = 'sports';

    protected static string|\UnitEnum|null $navigationGroup = 'Сайт и публикации';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    const PREFIX = 'autosport/';

    public static function getPages(): array
    {
        return ['index' => ManageSport::route('/'), 'create' => CreateSport::route('/create'), 'edit' => EditSport::route('/{record}/edit')];
    }
}

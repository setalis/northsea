<?php

namespace App\Filament\Resources;

use App\Models\News;

class NewsResource extends EntryResource
{
    protected static ?string $model = News::class;

    protected static ?string $pluralModelLabel = 'Новости';

    protected static ?string $modelLabel = 'новость';

    protected static ?string $slug = 'news';

    protected static string|\UnitEnum|null $navigationGroup = 'Сайт и публикации';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    const PREFIX = 'news/';

    public static function getPages(): array
    {
        return ['index' => ManageNews::route('/'), 'create' => CreateNews::route('/create'), 'edit' => EditNews::route('/{record}/edit')];
    }
}

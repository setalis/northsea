<?php

namespace App\Filament\Resources;

use App\Models\Page;

class PageResource extends EntryResource
{
    protected static ?string $model = Page::class;

    protected static ?string $pluralModelLabel = 'Страницы';

    protected static ?string $modelLabel = 'страницу';

    protected static ?string $slug = 'pages';

    protected static string|\UnitEnum|null $navigationGroup = 'Сайт и публикации';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    const PREFIX = '';

    public static function getPages(): array
    {
        return ['index' => ManagePage::route('/'), 'create' => CreatePage::route('/create'), 'edit' => EditPage::route('/{record}/edit')];
    }
}

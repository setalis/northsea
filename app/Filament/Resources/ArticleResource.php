<?php

namespace App\Filament\Resources;

use App\Models\Article;

class ArticleResource extends EntryResource
{
    protected static ?string $model = Article::class;

    protected static ?string $pluralModelLabel = 'Статьи';

    protected static ?string $modelLabel = 'статью';

    protected static ?string $slug = 'articles';

    protected static string|\UnitEnum|null $navigationGroup = 'Сайт и публикации';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    const PREFIX = 'article/';

    public static function getPages(): array
    {
        return ['index' => ManageArticle::route('/'), 'create' => CreateArticle::route('/create'), 'edit' => EditArticle::route('/{record}/edit')];
    }
}

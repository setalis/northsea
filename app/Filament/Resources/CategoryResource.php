<?php

namespace App\Filament\Resources;

use App\Models\Category;

class CategoryResource extends EntryResource
{
    protected static ?string $model = Category::class;

    protected static ?string $pluralModelLabel = 'Категории';

    protected static ?string $modelLabel = 'категорию';

    protected static ?string $slug = 'categories';

    protected static string|\UnitEnum|null $navigationGroup = 'Каталог';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    const PREFIX = 'product/';

    public static function getPages(): array
    {
        return ['index' => ManageCategory::route('/'), 'create' => CreateCategory::route('/create'), 'edit' => EditCategory::route('/{record}/edit')];
    }
}

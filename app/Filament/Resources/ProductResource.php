<?php

namespace App\Filament\Resources;

use App\Models\Product;

class ProductResource extends EntryResource
{
    protected static ?string $model = Product::class;

    protected static ?string $pluralModelLabel = 'Товары';

    protected static ?string $modelLabel = 'товар';

    protected static ?string $slug = 'products';

    protected static string|\UnitEnum|null $navigationGroup = 'Каталог';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    const PREFIX = 'product/';

    public static function getPages(): array
    {
        return ['index' => ManageProduct::route('/'), 'create' => CreateProduct::route('/create'), 'edit' => EditProduct::route('/{record}/edit')];
    }
}

<?php

namespace App\Filament\Resources;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

abstract class ManageEntries extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Создать '.static::$resource::getModelLabel())];
    }
}

<?php

namespace App\Filament\Resources\Technologies\Pages;

use App\Filament\Resources\Technologies\TechnologyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditTechnology extends EditRecord
{
    use Translatable;

    protected static string $resource = TechnologyResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make(), LocaleSwitcher::make()];
    }
}

<?php

namespace App\Filament\Resources\Technologies\Pages;

use App\Filament\Resources\Technologies\TechnologyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListTechnologies extends ListRecords
{
    use Translatable;

    protected static string $resource = TechnologyResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), LocaleSwitcher::make()];
    }
}

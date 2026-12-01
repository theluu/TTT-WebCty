<?php

namespace App\Filament\Resources\SeoMetadata\Pages;

use App\Filament\Resources\SeoMetadata\SeoMetadataResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListSeoMetadata extends ListRecords
{
    use Translatable;

    protected static string $resource = SeoMetadataResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), LocaleSwitcher::make()];
    }
}

<?php

namespace App\Filament\Resources\Markets\Pages;

use App\Filament\Resources\Markets\MarketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListMarkets extends ListRecords
{
    use Translatable;

    protected static string $resource = MarketResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), LocaleSwitcher::make()];
    }
}

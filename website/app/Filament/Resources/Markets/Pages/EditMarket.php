<?php

namespace App\Filament\Resources\Markets\Pages;

use App\Filament\Resources\Markets\MarketResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditMarket extends EditRecord
{
    use Translatable;

    protected static string $resource = MarketResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make(), LocaleSwitcher::make()];
    }
}

<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Resources\Offices\OfficeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditOffice extends EditRecord
{
    use Translatable;

    protected static string $resource = OfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make(), LocaleSwitcher::make()];
    }
}

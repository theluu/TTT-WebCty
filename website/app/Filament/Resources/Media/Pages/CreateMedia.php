<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreateMedia extends CreateRecord
{
    use Translatable;

    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [LocaleSwitcher::make()];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [...$data, ...\App\Support\MediaInfo::read($data['path']), 'uploaded_by' => auth()->id()];
    }
}

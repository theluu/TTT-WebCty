<?php

namespace App\Filament\Resources\Media\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('path')->label('Tệp ảnh')->disk('public')->directory('media/'.now()->format('Y/m'))
                ->image()->maxSize(5120)
    // No SVG: an SVG can carry scripts and is served from the site's own origin.
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
    ->rules(['mimes:jpg,jpeg,png,webp,avif'])
                ->required()->disabledOn('edit')->columnSpanFull(),
            TextInput::make('alt')->label('Mô tả ảnh (alt) — quan trọng cho SEO & khả năng tiếp cận')->maxLength(200)->columnSpanFull(),
        ])->columns(2);
    }
}

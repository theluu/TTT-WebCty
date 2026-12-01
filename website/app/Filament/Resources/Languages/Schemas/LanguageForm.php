<?php

namespace App\Filament\Resources\Languages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LanguageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Mã')->disabled(),
            TextInput::make('name')->label('Tên (tiếng Anh)')->required()->maxLength(60),
            TextInput::make('native_name')->label('Tên hiển thị trên website')->required()->maxLength(60),
            Toggle::make('is_enabled')->label('Bật trên website')->helperText('Tiếng Anh (mặc định) luôn bật.'),
        ])->columns(2);
    }
}

<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->label('Mã')->disabled(),
            TextInput::make('name')->label('Tên cột (footer)')->required()->maxLength(60),
        ])->columns(2);
    }
}

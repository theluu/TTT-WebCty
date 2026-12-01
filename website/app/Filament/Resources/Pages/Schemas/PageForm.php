<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\TextInput;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->label('Mã trang')->disabled(),
            TextInput::make('title')->label('Tên trang')->required()->maxLength(120),
            Fields::publishing(featured: false, order: false)->columnSpanFull(),
        ])->columns(2);
    }
}

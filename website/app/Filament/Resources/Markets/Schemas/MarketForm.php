<?php

namespace App\Filament\Resources\Markets\Schemas;

use Filament\Forms\Components\TextInput;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class MarketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Tên')->required()->maxLength(120),
            Fields::slug(),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

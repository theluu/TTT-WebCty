<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class CategoryForm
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

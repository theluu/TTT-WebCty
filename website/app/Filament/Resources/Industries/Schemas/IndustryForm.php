<?php

namespace App\Filament\Resources\Industries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class IndustryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Tên')->required()->maxLength(120),
            Fields::slug(),
            Textarea::make('description')->label('Mô tả')->rows(2)->columnSpanFull(),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

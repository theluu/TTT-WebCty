<?php

namespace App\Filament\Resources\Offices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class OfficeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Tên hiển thị')->required()->maxLength(120),
            TextInput::make('city')->label('Thành phố')->required()->maxLength(120),
            Textarea::make('address')->label('Địa chỉ')->rows(2)->columnSpanFull(),
            TextInput::make('phone')->label('Điện thoại')->tel(),
            TextInput::make('email')->label('Email')->email(),
            TextInput::make('map_url')->label('Link bản đồ')->url()->columnSpanFull(),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

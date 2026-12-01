<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class SubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('email')->label('Email')->disabled(),
            TextInput::make('locale')->label('Ngôn ngữ')->disabled(),
            \Filament\Forms\Components\DateTimePicker::make('consent_at')->label('Đồng ý lúc')->disabled(),
            \Filament\Forms\Components\DateTimePicker::make('unsubscribed_at')->label('Hủy đăng ký lúc'),
        ])->columns(2);
    }
}

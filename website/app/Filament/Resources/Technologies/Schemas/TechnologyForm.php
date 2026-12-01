<?php

namespace App\Filament\Resources\Technologies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class TechnologyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Tên')->required()->maxLength(120),
            Fields::slug(),
            Textarea::make('description')->label('Mô tả')->rows(2)->columnSpanFull(),
            TagsInput::make('logos')->label('Logo hiển thị (Java, Spring Boot, React, JavaScript, TypeScript, Angular, Node.js, Shopify, Python, .NET, PHP, Redux, MySQL, MongoDB, RabbitMQ, Docker, Firebase)')->columnSpanFull(),
            Select::make('color')->label('Màu viền thẻ')->options(['c1' => 'Đỏ', 'c2' => 'Xanh/Tím', 'c3' => 'Vàng'])->native(false),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

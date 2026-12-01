<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Họ tên (đã được duyệt)')->required()->maxLength(120),
            TextInput::make('role')->label('Chức danh')->maxLength(120),
            Textarea::make('bio')->label('Giới thiệu')->rows(3)->columnSpanFull(),
            TextInput::make('linkedin_url')->label('LinkedIn')->url(),
            Fields::media('photo_id', 'photo', 'Ảnh đại diện'),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

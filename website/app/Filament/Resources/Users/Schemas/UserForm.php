<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Illuminate\Support\Facades\Hash;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Họ tên')->required()->maxLength(120),
            TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('password')->label('Mật khẩu')->password()->revealable()
                ->rule(\Illuminate\Validation\Rules\Password::min(12)->mixedCase()->numbers())
                ->dehydrated(fn (?string $state) => filled($state))
                ->required(fn (string $operation) => $operation === 'create')
                ->helperText('Để trống khi sửa nếu không đổi mật khẩu. Tối thiểu 12 ký tự, có chữ hoa, chữ thường và số.'),
            CheckboxList::make('roles')->label('Vai trò')->relationship('roles', 'name')
                ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\Permissions::ROLE_LABELS[$record->name] ?? $record->name)
                ->columns(2),
        ])->columns(2);
    }
}

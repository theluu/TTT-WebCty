<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Mã vai trò')->required()->maxLength(60)->unique(ignoreRecord: true)->disabled(fn ($record) => $record && in_array($record->name, array_keys(\App\Support\Permissions::ROLES), true)),
            CheckboxList::make('permissions')->label('Quyền')->relationship('permissions', 'name')
                ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\Permissions::LABELS[$record->name] ?? $record->name)
                ->columns(2),
        ])->columns(1);
    }
}

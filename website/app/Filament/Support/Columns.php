<?php

namespace App\Filament\Support;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class Columns
{
    public static function status(): TextColumn
    {
        return TextColumn::make('status')->label('Trạng thái')->badge()->sortable();
    }

    public static function locales(): TextColumn
    {
        return TextColumn::make('published_locales')->label('Ngôn ngữ')->badge()->color('gray')
            ->formatStateUsing(fn ($state) => strtoupper((string) $state));
    }

    public static function active(): ToggleColumn
    {
        return ToggleColumn::make('is_active')->label('Hiển thị');
    }

    public static function featured(): IconColumn
    {
        return IconColumn::make('is_featured')->label('Nổi bật')->boolean()->toggleable();
    }

    public static function updated(): TextColumn
    {
        return TextColumn::make('updated_at')->label('Cập nhật')->since()->sortable()->toggleable();
    }
}

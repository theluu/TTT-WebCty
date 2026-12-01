<?php

namespace App\Filament\Resources\Services\Tables;

use App\Filament\Support\Columns;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Tên')->searchable()->sortable(),
                TextColumn::make('slug')->toggleable(),
                Columns::status(),
                Columns::locales(),
                Columns::updated(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Trạng thái')->options(\App\Enums\ContentStatus::class),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

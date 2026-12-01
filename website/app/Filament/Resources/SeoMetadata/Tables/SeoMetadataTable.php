<?php

namespace App\Filament\Resources\SeoMetadata\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeoMetadataTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('seoable_type')->label('Loại')->formatStateUsing(fn ($state) => class_basename($state))->badge(),
                TextColumn::make('seoable.slug')->label('Đối tượng')->default(fn ($record) => $record->seoable?->key ?? $record->seoable?->slug),
                TextColumn::make('title')->label('Meta title')->limit(50),
                IconColumn::make('noindex')->label('Noindex')->boolean(),
            ])
            ->filters([

            ])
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

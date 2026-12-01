<?php

namespace App\Filament\Resources\Media\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path')->label('')->disk('public')->square(),
                TextColumn::make('filename')->label('Tệp')->searchable(),
                TextColumn::make('alt')->label('Alt')->limit(40),
                TextColumn::make('size')->label('Dung lượng')->formatStateUsing(fn ($state) => number_format($state / 1024).' KB'),
                TextColumn::make('width')->label('Kích thước')->formatStateUsing(fn ($state, $record) => $record->width ? $record->width.'×'.$record->height : '—'),
            ])
            ->filters([

            ])
            ->defaultSort('created_at', 'desc')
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

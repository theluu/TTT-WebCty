<?php

namespace App\Filament\Resources\Subscribers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class SubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->label('Email')->searchable()->copyable(),
                TextColumn::make('locale')->label('NN')->badge(),
                TextColumn::make('created_at')->label('Đăng ký')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('unsubscribed_at')->label('Đã hủy')->dateTime('d/m/Y')->placeholder('—'),
            ])
            ->filters([
                TernaryFilter::make('unsubscribed_at')->label('Đã hủy')->nullable(),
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

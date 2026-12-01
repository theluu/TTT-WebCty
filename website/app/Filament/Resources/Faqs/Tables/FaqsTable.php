<?php

namespace App\Filament\Resources\Faqs\Tables;

use App\Filament\Support\Columns;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Câu hỏi')->limit(70)->searchable(),
                TextColumn::make('group')->label('Nhóm')->badge(),
                Columns::active(),
            ])
            ->filters([
                SelectFilter::make('group')->label('Nhóm')->options(['services' => 'Dịch vụ', 'contact' => 'Liên hệ', 'careers' => 'Tuyển dụng', 'general' => 'Chung']),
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

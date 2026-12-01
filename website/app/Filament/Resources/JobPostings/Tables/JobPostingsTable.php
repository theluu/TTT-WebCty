<?php

namespace App\Filament\Resources\JobPostings\Tables;

use App\Filament\Support\Columns;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobPostingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Chức danh')->searchable(),
                TextColumn::make('location')->label('Địa điểm'),
                TextColumn::make('applications_count')->label('Hồ sơ')->counts('applications'),
                TextColumn::make('closes_at')->label('Hạn nộp')->date('d/m/Y'),
                Columns::status(),
            ])
            ->filters([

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

<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Filament\Support\Columns;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Tiêu đề')->searchable()->limit(60),
                TextColumn::make('category.slug')->label('Chủ đề')->badge(),
                Columns::status(),
                Columns::featured(),
                TextColumn::make('published_at')->label('Xuất bản')->date('d/m/Y')->sortable(),
                Columns::locales(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Trạng thái')->options(\App\Enums\ContentStatus::class),
                SelectFilter::make('category')->label('Chủ đề')->relationship('category', 'slug'),
            ])
            ->defaultSort('published_at', 'desc')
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

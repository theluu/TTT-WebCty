<?php

namespace App\Filament\Resources\JobApplications\Tables;

use App\Enums\ApplicationStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Họ tên')->searchable(),
                TextColumn::make('email')->label('Email')->searchable()->copyable(),
                TextColumn::make('job.slug')->label('Vị trí')->placeholder('Ứng tuyển chung'),
                TextColumn::make('status')->label('Trạng thái')->badge(),
                TextColumn::make('created_at')->label('Nộp lúc')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Trạng thái')->options(ApplicationStatus::class),
                SelectFilter::make('job')->label('Vị trí')->relationship('job', 'slug'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('cv')->label('Tải CV')->icon('heroicon-m-arrow-down-tray')
                    ->visible(fn ($record) => $record->cv_path && auth()->user()->can('downloadCv', $record))
                    ->url(fn ($record) => route('admin.cv', $record)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJobApplication extends EditRecord
{
    protected static string $resource = JobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make(), \Filament\Actions\Action::make('cv')->label('Tải CV')->icon('heroicon-m-arrow-down-tray')->visible(fn () => $this->record->cv_path && auth()->user()->can('downloadCv', $this->record))->url(fn () => route('admin.cv', $this->record))];
    }
}

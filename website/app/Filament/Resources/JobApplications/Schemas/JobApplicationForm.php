<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Enums\ApplicationStatus;
use Filament\Actions\Action;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ứng viên')->schema([
                TextInput::make('full_name')->label('Họ tên')->disabled(),
                TextInput::make('email')->label('Email')->disabled(),
                TextInput::make('portfolio_url')->label('LinkedIn / Portfolio')->disabled()->suffixAction(fn (?string $state) => $state ? Action::make('open')->icon('heroicon-m-arrow-top-right-on-square')->url($state, true) : null),
                TextInput::make('cv_original_name')->label('CV')->disabled()->placeholder('Không có'),
                \Filament\Forms\Components\DateTimePicker::make('consent_at')->label('Đồng ý xử lý dữ liệu lúc')->disabled(),
                TextInput::make('locale')->label('Ngôn ngữ')->disabled(),
            ])->columns(2)->columnSpan(2),
            Section::make('Xử lý')->schema([
                Select::make('status')->label('Trạng thái')->options(ApplicationStatus::class)->required()->native(false),
                Textarea::make('notes')->label('Ghi chú nội bộ')->rows(6),
            ])->columnSpan(1),
        ])->columns(3);
    }
}

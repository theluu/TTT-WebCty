<?php

namespace App\Filament\Resources\JobPostings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class JobPostingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Vị trí')->schema([
                Fields::title('title', 'Chức danh'),
                Fields::slug(),
                Textarea::make('summary')->label('Tóm tắt')->rows(3),
                Fields::rich('description', 'Mô tả công việc'),
            ])->columnSpan(2),
            Section::make('Thông tin')->schema([
                TextInput::make('department')->label('Bộ phận')->maxLength(120),
                TextInput::make('location')->label('Địa điểm')->maxLength(120),
                Select::make('employment_type')->label('Hình thức')->options(['FULL_TIME' => 'Toàn thời gian', 'PART_TIME' => 'Bán thời gian', 'CONTRACTOR' => 'Hợp đồng', 'INTERN' => 'Thực tập'])->native(false),
                Select::make('work_mode')->label('Cách làm việc')->options(['Onsite' => 'Tại văn phòng', 'Hybrid' => 'Hybrid', 'Remote' => 'Từ xa'])->native(false),
                DatePicker::make('closes_at')->label('Hạn nộp'),
            ])->columnSpan(1),
            Fields::publishing()->columnSpanFull(),
        ])->columns(3);
    }
}

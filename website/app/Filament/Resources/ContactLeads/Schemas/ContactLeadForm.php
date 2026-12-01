<?php

namespace App\Filament\Resources\ContactLeads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TagsInput;
use App\Enums\LeadStatus;
use Filament\Schemas\Schema;

class ContactLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Yêu cầu')->schema([
                TextInput::make('full_name')->label('Họ tên')->disabled(),
                TextInput::make('email')->label('Email')->disabled(),
                TextInput::make('company')->label('Công ty')->disabled(),
                TextInput::make('country')->label('Quốc gia')->disabled(),
                TextInput::make('service_interest')->label('Dịch vụ quan tâm')->disabled()->placeholder('Chưa chắc chắn'),
                TagsInput::make('technologies')->label('Công nghệ')->disabled(),
                TextInput::make('team_size')->label('Quy mô')->disabled(),
                TextInput::make('timeline')->label('Thời gian')->disabled(),
                Textarea::make('message')->label('Chi tiết dự án')->disabled()->rows(5)->columnSpanFull(),
                TextInput::make('source_page')->label('Trang nguồn')->disabled()->columnSpanFull(),
                \Filament\Forms\Components\KeyValue::make('utm')->label('UTM')->disabled()->columnSpanFull(),
                \Filament\Forms\Components\DateTimePicker::make('consent_at')->label('Đồng ý lúc')->disabled(),
                TextInput::make('locale')->label('Ngôn ngữ')->disabled(),
            ])->columns(2)->columnSpan(2),
            Section::make('Xử lý')->schema([
                Select::make('status')->label('Trạng thái')->options(LeadStatus::class)->required()->native(false),
                Select::make('assigned_to')->label('Người phụ trách')->relationship('assignee', 'name')->preload(),
                Textarea::make('notes')->label('Ghi chú nội bộ')->rows(8),
            ])->columnSpan(1),
        ])->columns(3);
    }
}

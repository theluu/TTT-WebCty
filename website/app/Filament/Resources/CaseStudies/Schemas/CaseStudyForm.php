<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Nội dung')->description('Chỉ xuất bản khi đã có sự đồng ý của khách hàng.')->schema([
                Fields::title('title', 'Tên dự án'),
                Fields::slug(),
                TextInput::make('client_name')->label('Khách hàng (nếu được phép công bố)')->maxLength(150),
                Textarea::make('summary')->label('Tóm tắt (Thách thức / Vai trò / Kết quả)')->rows(4),
                TagsInput::make('tags')->label('Công nghệ / nhãn'),
                Fields::rich('body', 'Nội dung chi tiết'),
            ])->columnSpan(2),
            Section::make('Liên kết')->schema([
                Select::make('industry_id')->label('Lĩnh vực')->relationship('industry', 'slug')->preload(),
                Fields::media('image_id', 'image'),
            ])->columnSpan(1),
            Fields::publishing()->columnSpanFull(),
        ])->columns(3);
    }
}

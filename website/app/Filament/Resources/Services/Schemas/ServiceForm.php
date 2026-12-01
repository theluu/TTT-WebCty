<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Nội dung')->schema([
                Fields::title('title', 'Tên dịch vụ'),
                TextInput::make('short_title')->label('Tên ngắn (thẻ trang chủ, form liên hệ)')->maxLength(120),
                Fields::slug(),
                TextInput::make('tagline')->label('Nhãn nhỏ')->maxLength(120),
                Textarea::make('summary')->label('Tóm tắt (thẻ trang chủ)')->rows(3),
                Textarea::make('excerpt')->label('Mô tả (trang dịch vụ)')->rows(3),
                Textarea::make('best_for')->label('Phù hợp với')->rows(2),
                Textarea::make('discuss')->label('Nội dung cần trao đổi')->rows(2),
                TagsInput::make('highlights')->label('Điểm nổi bật (trang chi tiết)'),
                Fields::rich('body', 'Nội dung chi tiết'),
            ])->columnSpan(2),
            Section::make('Hiển thị')->schema([
                Select::make('visual')->label('Hình minh họa')->options(['staff' => 'Nhóm người', 'dedicated' => 'Sơ đồ đội', 'project' => 'Lá cờ'])->native(false),
                TextInput::make('visual_label')->label('Nhãn trên hình'),
                Select::make('color')->label('Màu viền thẻ')->options(['c1' => 'Đỏ', 'c2' => 'Xanh', 'c3' => 'Vàng'])->native(false),
                Fields::media('image_id', 'image'),
            ])->columnSpan(1),
            Fields::publishing()->columnSpanFull(),
        ])->columns(3);
    }
}

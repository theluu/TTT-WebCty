<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Nội dung')->schema([
                Fields::title('title', 'Tên sản phẩm'),
                Fields::slug(),
                TextInput::make('anchor')->label('Anchor trên trang Services (#…)')->maxLength(50)->regex('/^[a-z0-9-]*$/'),
                TextInput::make('tagline')->label('Nhãn nhỏ')->maxLength(150),
                Textarea::make('excerpt')->label('Mô tả')->rows(3),
                Textarea::make('built_for')->label('Dành cho')->rows(2),
                TagsInput::make('highlights')->label('Tính năng (danh sách chấm)'),
                TagsInput::make('tags')->label('Nhãn (chips)'),
                Fields::rich('body', 'Nội dung chi tiết'),
            ])->columnSpan(2),
            Section::make('Hiển thị')->schema([
                Select::make('visual')->label('Hình minh họa')->options(['education' => 'Giáo dục', 'library' => 'Thư viện', 'training' => 'Đào tạo', 'enterprise' => 'Doanh nghiệp'])->native(false),
                TextInput::make('visual_label')->label('Nhãn trên hình'),
                TextInput::make('external_url')->label('Website sản phẩm')->url()->maxLength(255),
                Fields::media('image_id', 'image'),
            ])->columnSpan(1),
            Fields::publishing()->columnSpanFull(),
        ])->columns(3);
    }
}

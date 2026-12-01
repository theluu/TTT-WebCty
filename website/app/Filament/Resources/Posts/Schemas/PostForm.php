<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Bài viết')->schema([
                Fields::title(),
                Fields::slug(),
                Textarea::make('excerpt')->label('Tóm tắt')->rows(3)->maxLength(400),
                Fields::rich('body', 'Nội dung'),
            ])->columnSpan(2),
            Section::make('Phân loại')->schema([
                Select::make('category_id')->label('Chủ đề')->relationship('category', 'slug')->preload(),
                Select::make('markets')->label('Thị trường')->relationship('markets', 'slug')->multiple()->preload(),
                TextInput::make('author_name')->label('Tác giả')->maxLength(120),
                TextInput::make('reading_minutes')->label('Phút đọc')->numeric()->minValue(1)->maxValue(120),
                Fields::media('cover_id', 'cover', 'Ảnh bìa'),
            ])->columnSpan(1),
            Fields::publishing(order: false)->columnSpanFull(),
        ])->columns(3);
    }
}

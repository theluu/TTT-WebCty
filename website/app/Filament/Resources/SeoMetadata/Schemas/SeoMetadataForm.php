<?php

namespace App\Filament\Resources\SeoMetadata\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use App\Filament\Support\Fields;
use Filament\Forms\Components\MorphToSelect;
use Filament\Schemas\Schema;

class SeoMetadataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            MorphToSelect::make('seoable')->label('Áp dụng cho')->types([
                MorphToSelect\Type::make(\App\Models\Page::class)->titleAttribute('key')->label('Trang'),
                MorphToSelect\Type::make(\App\Models\Service::class)->titleAttribute('slug')->label('Dịch vụ'),
                MorphToSelect\Type::make(\App\Models\Product::class)->titleAttribute('slug')->label('Sản phẩm'),
                MorphToSelect\Type::make(\App\Models\Post::class)->titleAttribute('slug')->label('Bài viết'),
                MorphToSelect\Type::make(\App\Models\JobPosting::class)->titleAttribute('slug')->label('Việc làm'),
                MorphToSelect\Type::make(\App\Models\CaseStudy::class)->titleAttribute('slug')->label('Dự án'),
            ])->required()->searchable()->columnSpanFull(),
            TextInput::make('title')->label('Meta title')->maxLength(70)->helperText('Tối đa ~60 ký tự.')->columnSpanFull(),
            Textarea::make('description')->label('Meta description')->maxLength(300)->rows(3)->helperText('Khoảng 150–160 ký tự.')->columnSpanFull(),
            TextInput::make('canonical_url')->label('Canonical URL (để trống = tự động)')->url(),
            Fields::media('og_image_id', 'ogImage', 'Ảnh Open Graph'),
            Toggle::make('noindex')->label('Không cho Google index (noindex)'),
        ])->columns(2);
    }
}

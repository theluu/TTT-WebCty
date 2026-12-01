<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use App\Filament\Support\Fields;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('group')->label('Nhóm')->options(['services' => 'Dịch vụ', 'contact' => 'Liên hệ', 'careers' => 'Tuyển dụng', 'general' => 'Chung'])->required()->native(false),
            Textarea::make('question')->label('Câu hỏi')->required()->rows(2)->columnSpanFull(),
            Textarea::make('answer')->label('Trả lời')->required()->rows(4)->columnSpanFull(),
            Fields::activation()->columnSpanFull(),
        ])->columns(2);
    }
}

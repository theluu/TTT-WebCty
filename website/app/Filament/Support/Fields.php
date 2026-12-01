<?php

namespace App\Filament\Support;

use App\Enums\ContentStatus;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/** Reusable admin form blocks (Vietnamese labels). */
class Fields
{
    /** @return array<string, string> */
    public static function localeOptions(): array
    {
        return collect(config('locales.supported'))->mapWithKeys(fn ($l, $code) => [$code => $l['native'].' ('.strtoupper($code).')'])->all();
    }

    public static function publishedLocales(): CheckboxList
    {
        return CheckboxList::make('published_locales')
            ->label('Ngôn ngữ đã duyệt (hiển thị & được index)')
            ->helperText('Chỉ ngôn ngữ được tích mới hiện bản dịch và được Google index. Nếu có tích English, các ngôn ngữ chưa tích sẽ hiện bản tiếng Anh (noindex). Nếu không tích English, nội dung chỉ xuất hiện ở các ngôn ngữ đã tích.')
            ->options(self::localeOptions())
            ->default(['en'])
            ->columns(4);
    }

    /** Draft/Published workflow block. */
    public static function publishing(bool $featured = true, bool $order = true): Section
    {
        return Section::make('Xuất bản')
            ->schema(array_filter([
                Select::make('status')->label('Trạng thái')->options(ContentStatus::class)->default(ContentStatus::Draft)->required()->native(false),
                DateTimePicker::make('published_at')->label('Ngày xuất bản')->seconds(false)
                    ->helperText('Để trống khi lưu "Đã xuất bản" sẽ dùng thời điểm hiện tại.'),
                self::publishedLocales()->columnSpanFull(),
                $featured ? Toggle::make('is_featured')->label('Nổi bật') : null,
                $order ? TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0) : null,
            ]))
            ->columns(2);
    }

    /** On/off block for simple content. */
    public static function activation(bool $order = true): Section
    {
        return Section::make('Hiển thị')
            ->schema(array_filter([
                Toggle::make('is_active')->label('Hiển thị trên website')->default(true),
                $order ? TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0) : null,
                self::publishedLocales()->columnSpanFull(),
            ]))
            ->columns(2);
    }

    public static function slug(string $from = 'title'): TextInput
    {
        return TextInput::make('slug')
            ->label('Đường dẫn (slug)')
            ->required()
            ->maxLength(150)
            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
            ->unique(ignoreRecord: true)
            ->helperText('Chữ thường, số và dấu gạch ngang. Dùng chung cho mọi ngôn ngữ.');
    }

    /** Title input that fills the slug on create. */
    public static function title(string $name = 'title', string $label = 'Tiêu đề'): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, Get $get, Set $set, string $operation) {
                if ($operation === 'create' && blank($get('slug'))) {
                    $set('slug', Str::slug((string) $state));
                }
            });
    }

    public static function media(string $name, string $relationship, string $label = 'Ảnh'): Select
    {
        return Select::make($name)
            ->label($label)
            ->relationship($relationship, 'filename')
            ->searchable()
            ->preload()
            ->helperText('Tải ảnh lên ở Hệ thống › Media rồi chọn ở đây.');
    }

    public static function rich(string $name, string $label = 'Nội dung'): RichEditor
    {
        return RichEditor::make($name)
            ->label($label)
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'link'],
                ['h2', 'h3', 'blockquote', 'codeBlock'],
                ['bulletList', 'orderedList', 'table'],
                ['undo', 'redo'],
            ])
            ->columnSpanFull();
    }
}

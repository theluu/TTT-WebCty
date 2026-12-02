<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\Permissions;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class Settings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Hệ thống';

    protected static ?int $navigationSort = 9;

    protected static ?string $title = 'Cài đặt';

    protected static ?string $slug = 'settings';

    /** Keys editable here; values are stored as JSON in the settings table. */
    public const KEYS = ['legal_name', 'address', 'email', 'phone', 'hotline', 'linkedin_url', 'facebook_url', 'youtube_url', 'business_hours', 'booking_url', 'notify_sales_email', 'notify_hr_email', 'seo_default_title', 'seo_default_description'];

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can(Permissions::SYSTEM) ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(array_intersect_key(Setting::allCached(), array_flip(self::KEYS)));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Thông tin doanh nghiệp')->schema([
                    TextInput::make('legal_name')->label('Tên pháp lý')->maxLength(150),
                    TextInput::make('address')->label('Địa chỉ trụ sở')->maxLength(255),
                    TextInput::make('email')->label('Email liên hệ')->email(),
                    TextInput::make('phone')->label('Điện thoại')->maxLength(40),
                    TextInput::make('hotline')->label('Hotline')->maxLength(40),
                    TextInput::make('linkedin_url')->label('LinkedIn')->url(),
                    TextInput::make('facebook_url')->label('Facebook')->url(),
                    TextInput::make('youtube_url')->label('YouTube')->url(),
                    TextInput::make('business_hours')->label('Giờ làm việc & múi giờ')->maxLength(120)->helperText('Để trống để ẩn trên trang Liên hệ.'),
                    TextInput::make('booking_url')->label('Link đặt lịch gọi 30 phút')->url()->helperText('Calendly, Google Calendar… Để trống: nút "Book a 30-Min Call" dẫn tới thẻ đặt lịch trên trang Liên hệ.'),
                ])->columns(2),
                Section::make('Email nhận thông báo')->schema([
                    TextInput::make('notify_sales_email')->label('Sales (form liên hệ)')->email(),
                    TextInput::make('notify_hr_email')->label('HR (form ứng tuyển)')->email(),
                ])->columns(2),
                Section::make('SEO mặc định')->schema([
                    TextInput::make('seo_default_title')->label('Title mặc định')->maxLength(70),
                    Textarea::make('seo_default_description')->label('Description mặc định')->maxLength(300)->rows(2),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([\Filament\Schemas\Components\EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Lưu')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        foreach ($this->form->getState() as $key => $value) {
            if (in_array($key, self::KEYS, true)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        Notification::make()->title('Đã lưu cài đặt')->success()->send();
    }
}

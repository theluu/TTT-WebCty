<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestLeads extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Liên hệ gần đây';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', ContactLead::class) ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ContactLead::query()->latest()->limit(5))
            ->paginated(false)
            ->emptyStateHeading('Chưa có liên hệ nào')
            ->columns([
                TextColumn::make('full_name')->label('Họ tên'),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('company')->label('Công ty'),
                TextColumn::make('status')->label('Trạng thái')->badge(),
                TextColumn::make('created_at')->label('Gửi lúc')->since(),
            ])
            ->recordUrl(fn ($record) => route('filament.admin.resources.contact-leads.edit', $record));
    }
}

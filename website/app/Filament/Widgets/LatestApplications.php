<?php

namespace App\Filament\Widgets;

use App\Models\JobApplication;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestApplications extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Hồ sơ ứng viên gần đây';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', JobApplication::class) ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(JobApplication::query()->with('job')->latest()->limit(5))
            ->paginated(false)
            ->emptyStateHeading('Chưa có hồ sơ nào')
            ->columns([
                TextColumn::make('full_name')->label('Họ tên'),
                TextColumn::make('job.slug')->label('Vị trí')->placeholder('Ứng tuyển chung'),
                TextColumn::make('status')->label('Trạng thái')->badge(),
                TextColumn::make('created_at')->label('Nộp lúc')->since(),
            ])
            ->recordUrl(fn ($record) => route('filament.admin.resources.job-applications.edit', $record));
    }
}

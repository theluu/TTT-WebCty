<?php

namespace App\Filament\Widgets;

use App\Enums\ApplicationStatus;
use App\Enums\LeadStatus;
use App\Models\ContactLead;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Each stat is only shown to roles allowed to see the underlying data. */
class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user->can('viewAny', Post::class)) {
            $stats[] = Stat::make('Bài viết đã xuất bản', Post::visible()->count())
                ->description(Post::where('status', 'draft')->count().' bản nháp')->icon('heroicon-o-newspaper');
            $stats[] = Stat::make('Người đăng ký bản tin', Subscriber::whereNull('unsubscribed_at')->count())->icon('heroicon-o-envelope');
        }
        if ($user->can('viewAny', JobPosting::class)) {
            $stats[] = Stat::make('Việc làm đang mở', JobPosting::visible()->count())->icon('heroicon-o-briefcase');
        }
        if ($user->can('viewAny', JobApplication::class)) {
            $stats[] = Stat::make('Hồ sơ mới', JobApplication::where('status', ApplicationStatus::New)->count())
                ->description(JobApplication::where('created_at', '>=', now()->subDays(7))->count().' trong 7 ngày')
                ->color('warning')->icon('heroicon-o-identification');
        }
        if ($user->can('viewAny', ContactLead::class)) {
            $stats[] = Stat::make('Liên hệ mới', ContactLead::where('status', LeadStatus::New)->count())
                ->description(ContactLead::where('created_at', '>=', now()->subDays(7))->count().' trong 7 ngày')
                ->color('danger')->icon('heroicon-o-inbox-arrow-down');
        }

        return $stats;
    }
}

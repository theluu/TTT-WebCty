<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ApplicationStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Reviewing = 'reviewing';
    case Interview = 'interview';
    case Offered = 'offered';
    case Hired = 'hired';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Mới',
            self::Reviewing => 'Đang xem xét',
            self::Interview => 'Phỏng vấn',
            self::Offered => 'Đã gửi offer',
            self::Hired => 'Đã tuyển',
            self::Rejected => 'Từ chối',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Reviewing => 'warning',
            self::Interview => 'primary',
            self::Offered => 'success',
            self::Hired => 'success',
            self::Rejected => 'danger',
        };
    }
}

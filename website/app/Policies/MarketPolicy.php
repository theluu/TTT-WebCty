<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class MarketPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::BLOG;
    }
}

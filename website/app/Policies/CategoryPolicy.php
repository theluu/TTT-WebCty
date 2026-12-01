<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class CategoryPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::BLOG;
    }
}

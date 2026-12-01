<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class JobPostingPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::JOBS;
    }
}

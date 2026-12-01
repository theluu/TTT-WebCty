<?php

namespace App\Policies;

use App\Support\Permissions;

class RolePolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::USERS;
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class SubscriberPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::BLOG;
    }

    /** Records come only from the public forms. */
    public function create(User $user): bool
    {
        return false;
    }
}

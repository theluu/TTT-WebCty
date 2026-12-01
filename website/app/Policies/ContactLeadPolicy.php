<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class ContactLeadPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::LEADS;
    }

    /** Records come only from the public forms. */
    public function create(User $user): bool
    {
        return false;
    }
}

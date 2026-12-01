<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class LanguagePolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::SYSTEM;
    }

    /** The supported locale set is fixed in config/locales.php. */
    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, \Illuminate\Database\Eloquent\Model $model): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}

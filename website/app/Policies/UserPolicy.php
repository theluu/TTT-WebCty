<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class UserPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::USERS;
    }

    /** Nobody deletes their own account from the admin. */
    public function delete(User $user, \Illuminate\Database\Eloquent\Model $model): bool
    {
        return $this->allowed($user) && ! $user->is($model);
    }
}

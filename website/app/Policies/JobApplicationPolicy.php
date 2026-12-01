<?php

namespace App\Policies;

use App\Models\User;
use App\Models\JobApplication;
use App\Support\Permissions;

class JobApplicationPolicy extends PermissionPolicy
{
    protected function permission(): string
    {
        return Permissions::APPLICATIONS;
    }

    /** CV files are personal data: only roles that manage applications may download them. */
    public function downloadCv(User $user, JobApplication $application): bool
    {
        return $this->allowed($user);
    }

    /** Applications come only from the public form. */
    public function create(User $user): bool
    {
        return false;
    }
}

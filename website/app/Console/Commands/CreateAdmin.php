<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;

#[Signature('app:create-admin {email} {--name=Admin} {--role=super_admin} {--password= : Omit to be prompted (recommended)}')]
#[Description('Create or update an admin user with a role (super_admin, marketing, hr, sales)')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $role = $this->option('role');
        if (! array_key_exists($role, Permissions::ROLES)) {
            $this->error('Unknown role. Use one of: '.implode(', ', array_keys(Permissions::ROLES)));

            return self::FAILURE;
        }

        $pass = $this->option('password') ?: password('Password (min 12 chars, mixed case, numbers)');
        $v = Validator::make(['email' => $this->argument('email'), 'password' => $pass], [
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(12)->mixedCase()->numbers()],
        ]);
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(['email' => $this->argument('email')], ['name' => $this->option('name'), 'password' => $pass, 'email_verified_at' => now()]);
        $user->syncRoles([$role]);
        $this->info("User {$user->email} now has role {$role}.");

        return self::SUCCESS;
    }
}

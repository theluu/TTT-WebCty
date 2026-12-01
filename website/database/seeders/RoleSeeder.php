<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::all() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (Permissions::ROLES as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($permissions === ['*'] ? Permissions::all() : $permissions);
        }

        // First super admin from .env (only when provided and not existing yet).
        if (($email = env('ADMIN_EMAIL')) && ($password = env('ADMIN_PASSWORD')) && ! User::where('email', $email)->exists()) {
            User::create(['name' => 'Super Admin', 'email' => $email, 'password' => $password, 'email_verified_at' => now()])
                ->assignRole('super_admin');
        }
    }
}

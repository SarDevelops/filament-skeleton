<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\RolePermissionModule;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(
            ['role_type' => 'admin'],
            ['role_name' => 'Admin', 'is_active' => '1'],
        );

        $modules = collect([
            'Manage Users' => 'manage-users',
            'Manage Roles' => 'manage-roles',
            'Modules' => 'modules',
            'Email Templates' => 'email-templates',
            'General Setting' => 'general-setting',
        ])->map(fn (string $type, string $name) => RolePermissionModule::firstOrCreate(
            ['module_type' => $type],
            ['module_name' => $name],
        ));

        // `module_id` is a legacy NOT NULL column that is not mass assignable.
        if (! RolePermission::where('role_id', $role->id)->exists()) {
            (new RolePermission)->forceFill([
                'role_id' => $role->id,
                'module_id' => 0,
                'permissions' => $modules->map(fn ($module) => [
                    'module_id' => $module->id,
                    'permission' => ['view', 'create', 'create/edit', 'edit', 'delete'],
                ])->values()->all(),
            ])->save();
        }

        $admin = User::where('email', 'admin@example.com')->first() ?? tap((new User)->forceFill([
            'email' => 'admin@example.com',
            'name' => 'admin',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'password' => 'password', // hashed by the model cast; change after first login
            'role' => (string) $role->id,
            'is_administrator' => '1',
        ]))->save();

        Setting::firstOrCreate(['slug' => 'general-setting'], [
            'user_id' => $admin->id,
            'name' => 'General Setting',
            'value' => ['site-name' => config('app.name')],
        ]);

        foreach (['email-header' => 'Email Header', 'email-footer' => 'Email Footer'] as $slug => $name) {
            EmailTemplate::firstOrCreate(['slug' => $slug], ['name' => $name, 'message' => '', 'placeholders' => []]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use RuntimeException;

class MessagePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permission = Permission::findOrCreate('messages.manage', 'web');

        foreach (['super-admin', 'administrateur'] as $roleName) {
            $role = Role::where('name', $roleName)
                ->where('guard_name', 'web')
                ->first();

            if (!$role) {
                throw new RuntimeException("Le rôle {$roleName} est introuvable.");
            }

            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }
        }
    }
}

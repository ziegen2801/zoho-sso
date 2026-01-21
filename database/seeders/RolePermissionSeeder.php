<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'user.create', 'user.delete', 'user.view',
            'team.add', 'team.view',
            'code.submit', 'code.view',
            'audit.review', 'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $lead       = Role::firstOrCreate(['name' => 'lead']);
        $coder      = Role::firstOrCreate(['name' => 'coder']);
        $auditor    = Role::firstOrCreate(['name' => 'auditor']);

        $superadmin->givePermissionTo(Permission::all());

        $lead->givePermissionTo(['team.add', 'team.view', 'user.view']);
        $coder->givePermissionTo(['code.submit', 'code.view']);
        $auditor->givePermissionTo(['audit.review', 'audit.view']);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Client\Permission;
use App\Models\Client\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $staffRole = Role::where('name', 'staff')->first();

        $permissions = Permission::all();

        $adminRole->permissions()->sync($permissions);

        $staffPermissions = $permissions->whereIn('name', ['manage_orders', 'manage_contacts']);
        $staffRole->permissions()->sync($staffPermissions);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleHasPermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch roles dynamically
        $masterAdmin = Role::where('name', 'Master Administrator')->first();
        $customerService = Role::where('name', 'Customer Service')->first();

        // Fetch permissions dynamically
        $createUser = Permission::where('name', 'Create user')->first();
        $viewUser = Permission::where('name', 'View user')->first();
        $editUser = Permission::where('name', 'Edit user')->first();
        $deleteUser = Permission::where('name', 'Delete user')->first();
        $assignPermissions = Permission::where('name', 'Assign permissions to role')->first();

        // Ensure roles and permissions exist before inserting
        if ($masterAdmin && $customerService && $createUser && $viewUser && $editUser && $deleteUser && $assignPermissions) {
            $roleHasPermissions = [
                ['permission_id' => $createUser->id, 'role_id' => $masterAdmin->id],
                ['permission_id' => $createUser->id, 'role_id' => $customerService->id],
                ['permission_id' => $viewUser->id, 'role_id' => $masterAdmin->id],
                ['permission_id' => $viewUser->id, 'role_id' => $customerService->id],
                ['permission_id' => $editUser->id, 'role_id' => $masterAdmin->id],
                ['permission_id' => $deleteUser->id, 'role_id' => $masterAdmin->id],
                ['permission_id' => $assignPermissions->id, 'role_id' => $masterAdmin->id],
            ];

            DB::table('role_has_permissions')->insert($roleHasPermissions);
        } else {
            echo "Roles or permissions not found. Run Role and Permission seeders first.\n";
        }
    }
}
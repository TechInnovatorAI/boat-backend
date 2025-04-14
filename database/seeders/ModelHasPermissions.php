<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class ModelHasPermissions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch permissions dynamically to avoid foreign key errors
        $createUserPermission = Permission::where('name', 'Create user')->first();
        $viewUserPermission = Permission::where('name', 'View user')->first();
        $editUserPermission = Permission::where('name', 'Edit user')->first();
        $deleteUserPermission = Permission::where('name', 'Delete user')->first();
        $assignPermissionsToRolePermission = Permission::where('name', 'Assign permissions to role')->first();
        $manageRequirementsPermission = Permission::where('name', 'Manage requirements')->first();
        $ownerPermission = Permission::where('name', 'Owner Permissions')->first();

        // Fetch teams dynamically to avoid foreign key errors
        $administrationTeam = Team::where('name', 'Administration')->first();
        $llanreathTeam = Team::where('name', 'Llanreath')->first();

        // Fetch users dynamically to avoid foreign key errors


        // Ensure Permissions/Teams/Users exist before inserting model_has_permissions
        if ($createUserPermission && $viewUserPermission && $editUserPermission && $deleteUserPermission && $assignPermissionsToRolePermission && $manageRequirementsPermission && $administrationTeam && $llanreathTeam) {
            $modelHasPermissions = [
                [
                    'permission_id' => $createUserPermission->id, // Create user
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $administrationTeam->id, // Administration
                ],
                [
                    'role_id' => $viewUserPermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $administrationTeam->id, // Administration
                ],
                [
                    'role_id' => $editUserPermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $administrationTeam->id, // Administration
                ],
                [
                    'role_id' => $deleteUserPermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $administrationTeam->id, // Administration
                ],
                [
                    'role_id' => $assignPermissionsToRolePermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $administrationTeam->id, // Administration
                ],
                [
                    'role_id' => $ownerPermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => $llanreathTeam->id, // Llanreath
                ],
                [
                    'role_id' => $ownerPermission->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 1, // user1@gmail.com
                    'team_id' => $llanreathTeam->id, // Llanreath
                ],
            ];

            DB::table('model_has_permissions')->insert($modelHasPermissions);
        } else {
            echo "Team or Role not found. Run TeamsTableSeeder & RolesTableSeeder first.\n";
        }
    }
}
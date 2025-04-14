<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class ModelHasRolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch roles dynamically to avoid foreign key errors
        $adminRole = Role::where('name', 'Master Administrator')->first();
        $customerServiceRole = Role::where('name', 'Customer Service')->first();
        $ownerRole = Role::where('name', 'Owner')->first();
        $crewRole = Role::where('name', 'Captain')->first();

        // Ensure roles exist before inserting model_has_roles
        if ($adminRole && $customerServiceRole) {
            $modelHasRoles = [
                [
                    'role_id' => $adminRole->id, // Master Administrator
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => 1, // Administration
                ],
                [
                    'role_id' => $customerServiceRole->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => 1, // Administration
                ],
                [
                    'role_id' => $ownerRole->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 3, // admin@gmail.com
                    'team_id' => 2, // Administration
                ],
                [
                    'role_id' => $ownerRole->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 1, // user1@gmail.com
                    'team_id' => 2, // Llanreath
                ],
                [
                    'role_id' => $crewRole->id, // Customer Service
                    'model_type' => 'App\Models\User',
                    'model_id' => 2, // user2@gmail.com
                    'team_id' => 2, // Llanreath
                ],

            ];

            DB::table('model_has_roles')->insert($modelHasRoles);
        } else {
            echo "Roles not found. Run RolesTableSeeder first.\n";
        }
    }
}
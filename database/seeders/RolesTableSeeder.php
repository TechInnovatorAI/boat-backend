<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;


class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch team IDs dynamically
        $adminTeam = DB::table('teams')->where('name', 'Administration')->first();
        $llanreathTeam = DB::table('teams')->where('name', 'Llanreath')->first();

        // Ensure teams exist before proceeding
        if (!$adminTeam || !$llanreathTeam) {
            echo "One or more teams not found. Please seed the teams table first.\n";
            return;
        }

        $roles = [
            [
                'name' => 'Master Administrator',
                'team_id' => $adminTeam->id, // Admin Team
                'guard_name' => 'web',
            ],
            [
                'name' => 'Customer Service',
                'team_id' => $adminTeam->id, // Admin Team
                'guard_name' => 'web',
            ],
            [
                'name' => 'Owner',
                'team_id' => $llanreathTeam->id, // Llanreath
                'guard_name' => 'web',
            ],
            [
                'name' => 'Captain',
                'team_id' => $llanreathTeam->id, // Llanreath
                'guard_name' => 'web',
            ],
            [
                'name' => 'Navigator',
                'team_id' => $llanreathTeam->id, // Llanreath
                'guard_name' => 'web',
            ],
            [
                'name' => 'Medic',
                'team_id' => $llanreathTeam->id, // Llanreath
                'guard_name' => 'web',
            ],
        ];

        foreach ($roles as $key => $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
            // Role::create($role);
        }
    }
}

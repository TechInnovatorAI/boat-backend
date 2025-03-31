<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class ModelHasTeamsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch roles dynamically to avoid foreign key errors
        $adminUser = User::where('email', 'admin@gmail.com')->first();
        $ownerUser = User::where('email', 'user1@gmail.com')->first();
        $captainUser = User::where('email', 'user2@gmail.com')->first();
        $adminTeam = Team::where('name', 'Administration')->first();
        $llanreathTeam = Team::where('name', 'Llanreath')->first();

        // Ensure roles exist before inserting model_has_roles
        if ($adminUser && $ownerUser && $captainUser && $adminTeam && $llanreathTeam) {
            $modelHasTeams = [
                [
                    'user_id' => $adminUser->id, // admin@gmail.com, userid = 3
                    'team_id' => $adminTeam->id, // Administration Team
                ],
                [
                    'user_id' => $ownerUser->id, // user1@gmail.com, , userid = 1
                    'team_id' => $llanreathTeam->id, // Administration Team
                ],
                [
                    'user_id' => $captainUser->id, // user2@gmail.com, , userid = 2
                    'team_id' => $llanreathTeam->id, // Administration Team
                ],
            ];

            DB::table('model_has_teams')->insert($modelHasTeams);
        } else {
            echo "User or Team not found. Run UsersTable Seeder and TeamTableSeeder first.\n";
        }
    }
}
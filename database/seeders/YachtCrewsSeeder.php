<?php

namespace Database\Seeders;

use App\Models\Yacht;
use App\Models\YachtCrews;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtCrewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\YachtCrews::query()->delete();

        $yachtCrewMembers = [

            [
                'id' => 1,
                'yacht_id' => 1,
                'name' => 'Day Crew',
                'user_id' => 1,
            ],

            [
                'id' => 2,
                'yacht_id' => 1,
                'name' => 'Shetlands Crew',
                'user_id' => 2,
            ],

            [
                'id' => 3,
                'yacht_id' => 1,
                'name' => 'Maintenance Crew',
                'user_id' => 3,
            ],

        ];

        foreach ($yachtCrewMembers as $key => $yachtCrewMember) {
            YachtCrews::create($yachtCrewMember);
        }
    }
}

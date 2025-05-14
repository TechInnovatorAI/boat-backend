<?php

namespace Database\Seeders;

use App\Models\Yacht;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtCrewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\YachtCrew::query()->delete();

        $yachts = [

            [
                'id' => 1,
                'yacht_id' => 1,
                'user_id' => 1,
            ],

            [
                'id' => 2,
                'yacht_id' => 1,
                'user_id' => 2,
            ],

            [
                'id' => 3,
                'yacht_id' => 1,
                'user_id' => 3,
            ],

        ];

        foreach ($yachtCrews as $key => $yachtCrew) {
            YachtCrew::create($yachtCrew);
        }
    }
}

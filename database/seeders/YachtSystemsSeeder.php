<?php

namespace Database\Seeders;

use App\Models\YachtSystem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtSystemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\YachtSystem::query()->delete();

        $yachtSystems = [

            [
                'id' => 1,
                'yacht_id' => 1,
                'system_id' => 1,
            ],

            [
                'id' => 2,
                'yacht_id' => 1,
                'system_id' => 2,
            ],
        ];

        foreach ($yachtSystems as $key => $yachtSystem) {
            YachtSystem::create($yachtSystem);
        }
    }
}

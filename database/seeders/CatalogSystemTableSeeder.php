<?php

namespace Database\Seeders;


use App\Models\CatalogSystem;
use Illuminate\Database\Seeder;

class CatalogSystemTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\CatalogSystem::query()->delete();

        $catalogSystems = [
            [
                'id' => 1,
                'name' => 'Propulsion',
                'description' => 'Propulsion system including Engine, Gearbox, drive shaft, propeller and related console controls.',
            ],
            [
                'id' => 2,
                'name' => 'House plumbing',
                'description' => 'House plumbing including fresh & waster water storage, pumps, drainage etc.',
            ],
        ];

        foreach ($catalogSystems as $key => $catalogSystem) {
            CatalogSystem::create($catalogSystem);
        }
    }
}

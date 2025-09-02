<?php

namespace Database\Seeders;


use App\Models\SpcNodeType;
use App\Models\Team;
use App\Models\CatalogType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Role;

class SpcNodeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpcNodeType::query()->delete();

        $spcNodeTypes = [
            [
                'id' => 1,
                'name' => 'Liferaft',
                'description' => 'Liferafts',
            ],
            [
                'id' => 2,
                'name' => 'Engine',
                'description' => 'The motor of the yacht.',
            ],
            [
                'id' => 3,
                'name' => 'Engine Controls',
                'description' => 'Engine Controls.',
            ],
            [
                'id' => 4,
                'name' => 'Air Induction',
                'description' => 'Engine Controls.',
            ],
            [
                'id' => 5,
                'name' => 'AIS',
                'description' => 'Automatic Identification System.',
            ],
            [
                'id' => 6,
                'name' => 'Yacht',
                'description' => 'The whole yacht.',
            ],
        ];

        foreach ($spcNodeTypes as $key => $spcNodeType) {
            SpcNodeType::create($spcNodeType);
        }
    }
}

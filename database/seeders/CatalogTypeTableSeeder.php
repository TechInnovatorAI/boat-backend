<?php

namespace Database\Seeders;


use App\Models\Team;
use App\Models\CatalogType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Role;

class CatalogTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\CatalogType::query()->delete();

        $catalogTypes = [
            [
                'id' => 1,
                'name' => 'Yacht',
                'description' => 'Yachts, the highest level of the heirarchy below "fleet"',
            ],

            [
                'id' => 2,
                'name' => 'Engine',
                'description' => 'The motor of the yacht.',
            ],

        ];

        foreach ($catalogTypes as $key => $catalogType) {
            CatalogType::create($catalogType);
        }
    }
}

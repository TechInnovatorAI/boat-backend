<?php

namespace Database\Seeders;

use App\Models\CatalogMake;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogMakeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalogMakes = [
            [
                'id' => 1,
                'catalog_company_id' => 5,
                'name' => 'Bering',
            ],

            [
                'id' => 2,
                'catalog_company_id' => 7,
                'name' => 'Gardner',
            ],

            [
                'id' => 3,
                'catalog_company_id' => 1,
                'name' => 'Custom',
            ],
        ];

        foreach ($catalogMakes as $key => $catalogMake) {
            CatalogMake::create($catalogMake);
        }
    }
}

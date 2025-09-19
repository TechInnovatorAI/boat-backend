<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogUomSystemSeeder extends Seeder
{
    public function run(): void
    {
        $systems = [
            ['code' => 'si',             'name' => 'International System of Units (SI)'],
            ['code' => 'imperial',       'name' => 'Imperial'],
            ['code' => 'nautical',       'name' => 'Nautical'],
            ['code' => 'dimensionless',  'name' => 'Dimensionless'],
            ['code' => 'us_customary',   'name' => 'US Customary'],
            ['code' => 'non_si_metric',  'name' => 'Non-SI Metric'],
            ['code' => 'metric',         'name' => 'Metric (general)'],
            ['code' => 'practical',      'name' => 'Practical measure'],
        ];

        foreach ($systems as $system) {
            DB::table('catalog_uom_systems')->updateOrInsert(
                ['code' => $system['code']],
                [
                    'name' => $system['name'],
                    'description' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogUomQuantityKindSeeder extends Seeder
{
    public function run(): void
    {
        $kinds = [
            ['code' => 'area',          'name' => 'Area'],
            ['code' => 'concentration', 'name' => 'Concentration'],
            ['code' => 'displacement',  'name' => 'Displacement'],
            ['code' => 'length',        'name' => 'Length'],
            ['code' => 'nautical',      'name' => 'Nautical'],
            ['code' => 'count',         'name' => 'Count'],
            ['code' => 'speed',         'name' => 'Speed'],
            ['code' => 'power',         'name' => 'Power'],
            ['code' => 'mass',          'name' => 'Mass'],
            ['code' => 'volume',        'name' => 'Volume'],
            ['code' => 'dimensionless', 'name' => 'Dimensionless'],

        ];

        foreach ($kinds as $kind) {
            DB::table('catalog_uom_quantity_kinds')->updateOrInsert(
                ['code' => $kind['code']],
                [
                    'name' => $kind['name'],
                    'description' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
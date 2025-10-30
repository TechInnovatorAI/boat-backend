<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogUomQuantityKindSeeder extends Seeder
{
    public function run(): void
    {
        $kinds = [
            ['code' => 'area',              'name' => 'Area'],
            ['code' => 'concentration',     'name' => 'Concentration'],
            ['code' => 'displacement',      'name' => 'Displacement'],
            ['code' => 'length',            'name' => 'Length'],
            ['code' => 'nautical',          'name' => 'Nautical'],
            ['code' => 'count',             'name' => 'Count'],
            ['code' => 'speed',             'name' => 'Speed'],
            ['code' => 'power',             'name' => 'Power'],
            ['code' => 'mass',              'name' => 'Mass'],
            ['code' => 'volume',            'name' => 'Volume'],
            ['code' => 'percentage',        'name' => 'Percentage'],
            ['code' => 'ph',                'name' => 'pH'],
            ['code' => 'specific_gravity',  'name' => 'Specific Gravity'],
            ['code' => 'count',             'name' => 'Count'],
            ['code' => 'temperature',       'name' => 'Temperature'],
            ['code' => 'pressure',          'name' => 'Pressure'],
            ['code' => 'force',             'name' => 'Force/Torque'],
            ['code' => 'energy',            'name' => 'Energy / Work'],
            ['code' => 'frequency',         'name' => 'Frequency / Rotation'],
            ['code' => 'time',              'name' => 'Time / Duration'],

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
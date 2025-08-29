<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\CatalogUom;

class CatalogUomSeeder extends Seeder
{

    public function run(): void
    {
        // Delete all rows and reset ID counter
        CatalogUom::query()->delete();
        DB::statement('ALTER TABLE catalog_uoms AUTO_INCREMENT = 1');

        $units = [
            [
                'name' => 'micrograms per millilitre',
                'symbol' => 'μg/mL',
                'uom_quantity_kind_id' => 2, // 'concentration'
                'system_id' => 1, // 'si'
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'micrograms per millilitre',
                'is_base' => 1,
            [
                'name' => 'micromoles per litre',
                'symbol' => 'μmol/L',
                'uom_quantity_kind' => 2, //'concentration'
                'system_id' => 1, // 'si',
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'micromoles per litre',
                'is_base' => 1,
            ],
            [
                'name' => 'milligrams per decilitre',
                'symbol' => 'mg/dL',
                'uom_quantity_kind' => 2, // 'concentration'
                'system_id' => 1, //'si',
                'to_base_factor' => 1000000, // placeholder
                'description' => 'milligrams per decilitre',
                'is_base' => 0,
            ],
            [
                'name' => 'grams per litre',
                'symbol' => 'g/L',
                'uom_quantity_kind' => 2, //'concentration'
                'system_id' => 1, // 'si',
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'grams per litre',
                'is_base' => 1,
            ],
            ['symbol' => 'pH', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'acid-basepH'],
            ['symbol' => 'unit/μL', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'units per microlitre'],
            ['symbol' => 'Qualitative', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'Qualitative'],
            ['symbol' => 'mmol/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'millimoles per litre'],
            ['symbol' => 'SG', 'quantity_kind' => 'concentration', 'system' => 'dimensionless', 'description' => 'Specific Gravity'],
            ['symbol' => 'g/dl', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'grams per deciliter (%)'],
            ['symbol' => 'mg/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'milligrams per litre'],
            ['symbol' => '%', 'quantity_kind' => 'concentration', 'system' => 'dimensionless', 'description' => 'percent'],
            ['symbol' => 'm', 'quantity_kind' => 'length', 'system' => 'si', 'description' => 'Meter'],
            ['symbol' => 'ft', 'quantity_kind' => 'length', 'system' => 'imperial', 'description' => 'feet'],
            ['symbol' => 'km', 'quantity_kind' => 'length', 'system' => 'si', 'description' => 'kilometer'],
            ['symbol' => 'kg', 'quantity_kind' => 'displacement', 'system' => 'si', 'description' => 'kilogram'],
            ['symbol' => 'lb', 'quantity_kind' => 'displacement', 'system' => 'imperial', 'description' => 'pound'],
            ['symbol' => 'L', 'quantity_kind' => 'displacement', 'system' => 'si', 'description' => 'litre'],
            ['symbol' => 'gal_us', 'quantity_kind' => 'displacement', 'system' => 'imperial', 'description' => 'gallon'],
            ['symbol' => 'gal_imp', 'quantity_kind' => 'displacement', 'system' => 'imperial', 'description' => 'gallon'],
            ['symbol' => 'ea', 'quantity_kind' => 'count', 'system' => 'dimensionless', 'description' => 'each (count of items)'],
            ['symbol' => 'kn', 'quantity_kind' => 'speed', 'system' => 'nautical', 'description' => 'knots (nautical miles per hour)'],
            ['symbol' => 'km/h', 'quantity_kind' => 'speed', 'system' => 'si', 'description' => 'kilometers per hour'],
            ['symbol' => 'mi/h', 'quantity_kind' => 'speed', 'system' => 'imperial', 'description' => 'miles per hour'],
            ['symbol' => 'nmi', 'quantity_kind' => 'length', 'system' => 'nautical', 'description' => 'nautical miles'],
            ['symbol' => 'mi', 'quantity_kind' => 'length', 'system' => 'imperial', 'description' => 'miles'],
            ['symbol' => 'kW', 'quantity_kind' => 'power', 'system' => 'si', 'description' => 'Kilowatt'],
            ['symbol' => 'PS', 'quantity_kind' => 'power', 'system' => 'si', 'description' => 'metric horsepower'],
            ['symbol' => 'hp', 'quantity_kind' => 'power', 'system' => 'imperial', 'description' => 'horsepower (mechanical)'],
            ['symbol' => 'nm', 'quantity_kind' => 'length', 'system' => 'si', 'description' => 'nanometre'],
            ['symbol' => 't',       'quantity_kind' => 'displacement', 'system' => 'non_si_metric', 'description' => 'tonne (metric), 1000 kg'],
            ['symbol' => 'ton_us',  'quantity_kind' => 'displacement', 'system' => 'us_customary',  'description' => 'short ton (US), 2000 lb'],
            ['symbol' => 'ton_imp', 'quantity_kind' => 'displacement', 'system' => 'imperial',      'description' => 'long ton (Imperial), 2240 lb'],
            ['symbol' => 'm2', 'quantity_kind' => 'area', 'system' => 'si', 'description' => 'square metre'],
            ['symbol' => 'ft2', 'quantity_kind' => 'area', 'system' => 'imperial', 'description' => 'square foot'],
        ];

        foreach ($units as $key => $unit) {
            CatalogUom::create($unit);
        }
    }
}

/*
| Type              | Example Units             | System                 |
| ----------------- | ------------------------- | ---------------------- |
| Volume            | litre (L), gallon (US/UK) | si, imperial           |
| Speed             | knots                     | nautical               |
| Distance          | nautical mile, kilometre  | nautical, si           |
| Pressure          | bar, psi                  | si, imperial           |
| Area (e.g. sails) | square metre, square foot | si, imperial           |
| Depth             | metre, foot, fathom       | si, imperial, nautical |
*/

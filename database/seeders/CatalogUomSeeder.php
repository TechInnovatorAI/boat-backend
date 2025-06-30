<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\CatalogUom;

class CatalogUomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */


    public function run()
    {
        // Delete all rows and reset ID counter
        CatalogUom::query()->delete();
        DB::statement('ALTER TABLE catalog_uoms AUTO_INCREMENT = 1');

        $units = [
            ['symbol' => 'μg/mL', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'micrograms per millilitres'],
            ['symbol' => 'μmol/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'micromoles per litre'],
            ['symbol' => 'mg/dL', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'milligrams per decilitre'],
            ['symbol' => 'g/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'grams per litre'],
            ['symbol' => 'pH', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'acid-basepH'],
            ['symbol' => 'unit/μL', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'units per microlitre'],
            ['symbol' => 'Qualitative', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'Qualitative'],
            ['symbol' => 'mmol/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'millimoles per litre'],
            ['symbol' => 'SG', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'Specific Gravity'],
            ['symbol' => 'g/dl', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'grams per deciliter (%)'],
            ['symbol' => 'mg/L', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'milligrams per litre'],
            ['symbol' => '%', 'quantity_kind' => 'concentration', 'system' => 'si', 'description' => 'percent'],
            ['symbol' => 'm', 'quantity_kind' => 'length', 'system' => 'si', 'description' => 'Meter'],
            ['symbol' => 'ft', 'quantity_kind' => 'length', 'system' => 'imperial', 'description' => 'feet'],
            ['symbol' => 'km', 'quantity_kind' => 'length', 'system' => 'si', 'description' => 'kilometer'],
            ['symbol' => 'kg', 'quantity_kind' => 'displacement', 'system' => 'si', 'description' => 'kilogram'],
            ['symbol' => 'lb', 'quantity_kind' => 'displacement', 'system' => 'imperial', 'description' => 'pound'],
            ['symbol' => 'L', 'quantity_kind' => 'displacement', 'system' => 'si', 'description' => 'litre'],
            ['symbol' => 'gal', 'quantity_kind' => 'displacement', 'system' => 'imperial', 'description' => 'gallon'],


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

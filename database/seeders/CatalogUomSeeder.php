<?php

namespace Database\Seeders;

use App\Models\CatalogUomQuantityKind;
use App\Models\CatalogUomSystem;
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

        // Preload kinds: ['mass' => 10, 'length' => 11, ...]
        $kinds = CatalogUomQuantityKind::pluck('id', 'code');
        $sys = CatalogUomSystem::pluck('id', 'code');

        $units = [
            // mole concentration
            [
                'name' => 'micromoles per litre',
                'symbol' => 'μmol/L',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // placeholder > to do
                'description' => 'micromoles per litre',
                'is_base' => 1,
            ],
            [
                'name' => 'millimoles per litre',
                'symbol' => 'mmol/L',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000, // placeholder > to do
                'description' => 'millimoles per litre',
                'is_base' => 0,
            ],
            // mass concentration
            [
                'name' => 'micrograms per millilitre',
                'symbol' => 'μg/mL',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'micrograms per millilitre',
                'is_base' => 1,
            ],
            [
                'name' => 'milligrams per decilitre',
                'symbol' => 'mg/dL',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder
                'description' => 'milligrams per decilitre',
                'is_base' => 0,
            ],
            [
                'name' => 'grams per litre',
                'symbol' => 'g/L',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'grams per litre',
                'is_base' => 1,
            ],
            [
                'name' => '',
                'symbol' => 'g/dl',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'grams per deciliter (%)',
                'is_base' => 0,
            ],
            [
                'name' => '',
                'symbol' => 'mg/L',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'milligrams per litre',
                'is_base' => 0,
                ],

            // length / Distance
            [
                'name' => 'meter',
                'symbol' => 'm',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'Meter',
                'is_base' => 1,
            ],
            [
                'name' => 'feet',
                'symbol' => 'ft',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'feet',
                'is_base' => 0,
            ],
            [
                'name' => 'kilometers',
                'symbol' => 'km',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'kilometer',
                'is_base' => 0,
            ],
            [
                'name' => 'nanometer',
                'symbol' => 'nm',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'nanometer',
                'is_base' => 0,
            ],
            [
                'name' => 'nautical miles',
                'symbol' => 'nmi',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['nautical'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'nautical miles',
                'is_base' => 0,
            ],
            [
                'name' => 'miles',
                'symbol' => 'mi',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'miles',
                'is_base' => 0,
            ],
            // Mass
            [
                'name' => 'kilograms',
                'symbol' => 'kg',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'kilogram',
                'is_base' => 1,
            ],
            [
                'name' => 'metric tonne',
                'symbol' => 't',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['non_si_metric'],
                'to_base_factor' => 1000,
                'description' => 'tonne (metric), 1000 kg',
                'is_base' => 0,
            ],
            [
                'name' => 'pound',
                'symbol' => 'lb',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.45359237,
                'description' => 'pound',
                'is_base' => 0,
            ],
            [
                'name' => 'US ton',
                'symbol' => 'ton_us',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['us_customary'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'short ton (US), 2000 lb',
                'is_base' => 0,
            ],
            [
                'name' => 'Imperial ton',
                'symbol' => 'ton_imp',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'long ton (Imperial), 2240 lb',
                'is_base' => 0,
            ],
            // volume
            [
                'name' => 'Litres',
                'symbol' => 'L',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'litre',
                'is_base' => 1,
            ],
            [
                'name' => 'cubic meters',
                'symbol' => 'm³',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000,
                'description' => 'cubic meter',
                'is_base' => 1,
            ],
            [
                'name' => 'gallon',
                'symbol' => 'gal_us',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'gallon',
                'is_base' => 0,
            ],
            [
                'name' => '',
                'symbol' => 'gal_imp',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'gallon',
                'is_base' => 0,
            ],
            // Dimensionless
            [
                'name' => 'pH',
                'symbol' => 'pH',
                'uom_quantity_kind_id' => $kinds['dimensionless'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'acid-base pH',
                'is_base' => 1,
            ],
            [
                'name' => 'Specific Gravity',
                'symbol' => 'SG',
                'uom_quantity_kind_id' => $kinds['dimensionless'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'Specific Gravity',
                'is_base' => 1,
            ],
            [
                'name' => 'percent',
                'symbol' => '%',
                'uom_quantity_kind_id' => $kinds['dimensionless'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'percent',
                'is_base' => 1,
            ],
            [
                'name' => 'each',
                'symbol' => 'ea',
                'uom_quantity_kind_id' => $kinds['dimensionless'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'each (count of items)',
                'is_base' => 0,
            ],
            // speed - OK
            [
                'name' => 'Knots',
                'symbol' => 'kn',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['nautical'],
                'to_base_factor' => 1,
                'description' => 'knots (nautical miles per hour)',
                'is_base' => 1,
            ],
            [
                'name' => 'Kilometers per hour',
                'symbol' => 'km/h',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.539956803, // placeholder > to do
                'description' => 'kilometers per hour',
                'is_base' => 0,
            ],
            [
                'name' => 'speed',
                'symbol' => 'm/s',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1.943844492, // is_base
                'description' => 'meters per second',
                'is_base' => 0,
            ],
            [
                'name' => 'miles per hour',
                'symbol' => 'mi/h',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.868976242, // placeholder > to do
                'description' => 'miles per hour',
                'is_base' => 0,
            ],
            // power -OK
            [
                'name' => 'Kilowatts',
                'symbol' => 'kW',
                'uom_quantity_kind_id' => $kinds['power'],
                'to_base_factor' => 1, // placeholder > to do
                'system_id' => $sys['si'],
                'description' => 'Kilowatt',
                'is_base' => 1,
            ],
            [
                'name' => 'Watt',
                'symbol' => 'W',
                'uom_quantity_kind_id' => $kinds['power'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.0001,
                'description' => 'Watt',
                'is_base' => 0,
            ],
            [
                'name' => 'Metric horsepower',
                'symbol' => 'PS',
                'uom_quantity_kind_id' => $kinds['power'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.73549875,
                'description' => 'metric horsepower',
                'is_base' => 0,
            ],
            [
                'name' => 'Mechanical horsepower',
                'symbol' => 'hp',
                'uom_quantity_kind_id' => $kinds['power'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.745699872,
                'description' => 'horsepower (mechanical)',
                'is_base' => 0,
            ],
            // Area - OK
            [
                'name' => 'Square meters',
                'symbol' => 'm2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1,
                'description' => 'square meter',
                'is_base' => 1,
            ],
            [
                'name' => 'Square centimeters',
                'symbol' => 'm2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.0001,
                'description' => 'square centimeter',
                'is_base' => 0,
            ],
            [
                'name' => 'square feet',
                'symbol' => 'ft2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.09290304,
                'description' => 'square foot',
                'is_base' => 0,
            ],
        ];

        foreach ($units as $key => $unit) {
            CatalogUom::create($unit);
        }
    }
}

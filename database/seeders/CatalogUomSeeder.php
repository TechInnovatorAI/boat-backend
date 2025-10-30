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
                'name' => 'grams per deciliter',
                'symbol' => 'g/dl',
                'uom_quantity_kind_id' => $kinds['concentration'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000000, // placeholder > to do
                'description' => 'grams per deciliter',
                'is_base' => 0,
            ],
            [
                'name' => 'milligrams per litre',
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
                'to_base_factor' => 0.3048, // 1ft = 0.3048m
                'description' => 'feet',
                'is_base' => 0,
            ],
            [
                'name' => 'kilometers',
                'symbol' => 'km',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000, // 1km = 1000m
                'description' => 'kilometer',
                'is_base' => 0,
            ],
            [
                'name' => 'nanometer',
                'symbol' => 'nm',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1e-9, // 1nm = 1e-9m
                'description' => 'nanometer',
                'is_base' => 0,
            ],
            [
                'name' => 'nautical miles',
                'symbol' => 'nmi',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['nautical'],
                'to_base_factor' => 1852, // 1nm = 1852m
                'description' => 'nautical miles',
                'is_base' => 0,
            ],
            [
                'name' => 'miles',
                'symbol' => 'mi',
                'uom_quantity_kind_id' => $kinds['length'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1609.344, // 1mi = 1609.344m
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
                'to_base_factor' => 1000, // 1 t = 1000 kg
                'description' => 'tonne (metric), 1000 kg',
                'is_base' => 0,
            ],
            [
                'name' => 'pound',
                'symbol' => 'lb',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.45359237, // 1 lb = 0.45359237 kg
                'description' => 'pound',
                'is_base' => 0,
            ],
            [
                'name' => 'US ton',
                'symbol' => 'ton_us',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['us_customary'],
                'to_base_factor' => 907.18474, // 1 ton_us = 907.18474 kg
                'description' => 'short ton (US), 2000 lb',
                'is_base' => 0,
            ],
            [
                'name' => 'Imperial ton',
                'symbol' => 'ton_imp',
                'uom_quantity_kind_id' => $kinds['mass'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 1016.0469088, // 1 ton_imp = 1016.0469088 kg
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
                'to_base_factor' => 1000, // 1 m³ = 1000 l
                'description' => 'cubic meter',
                'is_base' => 0,
            ],
            [
                'name' => 'US gallon',
                'symbol' => 'gal_us',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 3.785411784, // 1 gal_us = 3.785411784 l
                'description' => 'gallon',
                'is_base' => 0,
            ],
            [
                'name' => 'imperial gallon',
                'symbol' => 'gal_imp',
                'uom_quantity_kind_id' => $kinds['volume'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 4.54609, // 1 gal_imp = 4.54609 l
                'description' => 'gallon',
                'is_base' => 0,
            ],
            // pH
            [
                'name' => 'pH',
                'symbol' => 'pH',
                'uom_quantity_kind_id' => $kinds['ph'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'acid-base pH',
                'is_base' => 1,
            ],
            // Specific Gravity
            [
                'name' => 'Specific Gravity',
                'symbol' => 'SG',
                'uom_quantity_kind_id' => $kinds['specific_gravity'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'Specific Gravity',
                'is_base' => 1,
            ],
            // percent
            [
                'name' => 'percent',
                'symbol' => '%',
                'uom_quantity_kind_id' => $kinds['percentage'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'percent',
                'is_base' => 1,
            ],
            // each
            [
                'name' => 'each',
                'symbol' => 'ea',
                'uom_quantity_kind_id' => $kinds['count'],
                'system_id' => $sys['dimensionless'],
                'to_base_factor' => 1,
                'description' => 'each (count of items)',
                'is_base' => 1,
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
                'to_base_factor' => 0.539956803, // 1 km/h = 0.539956803 kn
                'description' => 'kilometers per hour',
                'is_base' => 0,
            ],
            [
                'name' => 'speed',
                'symbol' => 'm/s',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1.943844492, // 1 m/s = 1.943844492 kn
                'description' => 'meters per second',
                'is_base' => 0,
            ],
            [
                'name' => 'miles per hour',
                'symbol' => 'mi/h',
                'uom_quantity_kind_id' => $kinds['speed'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.868976242, // 1 mi/h = 0.868976242 knots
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
                'to_base_factor' => 0.0001, // 1 W = 0.0001 kW
                'description' => 'Watt',
                'is_base' => 0,
            ],
            [
                'name' => 'Metric horsepower',
                'symbol' => 'PS',
                'uom_quantity_kind_id' => $kinds['power'],
                'system_id' => $sys['metric'],
                'to_base_factor' => 0.73549875, // 1 PS = 0.73549875 kW
                'description' => 'metric horsepower',
                'is_base' => 0,
            ],
            [
                'name' => 'Mechanical horsepower',
                'symbol' => 'hp',
                'uom_quantity_kind_id' => $kinds['power'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.745699872, // 1 hp = 0.745699872 kW
                'description' => 'horsepower (mechanical)',
                'is_base' => 0,
            ],
            // Area - OK
            [
                'name' => 'Square meters',
                'symbol' => 'm2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'square meter',
                'is_base' => 1,
            ],
            [
                'name' => 'Square centimeters',
                'symbol' => 'cm2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.0001, // 1 cm2 = 0.0001 m2
                'description' => 'square centimeter',
                'is_base' => 0,
            ],
            [
                'name' => 'square feet',
                'symbol' => 'ft2',
                'uom_quantity_kind_id' => $kinds['area'],
                'system_id' => $sys['imperial'],
                'to_base_factor' => 0.09290304, // 1 ft2 = 0.09290304 m2
                'description' => 'square foot',
                'is_base' => 0,
            ],
            // temperature
            [
                'name' => 'Degrees celsius',
                'symbol' => '°C',
                'uom_quantity_kind_id' => $kinds['temperature'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1,
                'description' => 'degrees Celsius',
                'is_base' => 1,
            ],
            [
                'name' => 'Fahrenheit',
                'symbol' => '°F',
                'uom_quantity_kind_id' => $kinds['temperature'],
                'system_id' => $sys['us_customary'],
                'to_base_factor' => null, // handled via offset formula °F = °C x 1.8  + 32
                'description' => 'degrees Fahrenheit',
                'is_base' => 0,
            ],
            [
                'name' => 'Kelvin',
                'symbol' => 'K',
                'uom_quantity_kind_id' => $kinds['temperature'],
                'system_id' => $sys['si'],
                'to_base_factor' => null, // handled via offset formula K = °C + 273.15
                'description' => 'Kelvin',
                'is_base' => 0,
            ],
            // pressure
            [
                'name' => 'Bar',
                'symbol' => 'bar',
                'uom_quantity_kind_id' => $kinds['pressure'],
                'system_id' => $sys['non_si_metric'],
                'to_base_factor' => 1,
                'description' => 'Bar',
                'is_base' => 1,
            ],
            [
                'name' => 'Pascal',
                'symbol' => 'Pa',
                'uom_quantity_kind_id' => $kinds['pressure'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1e-5, // 1 Pa = 1e-5 bar
                'description' => 'Pascal (N/m²)',
                'is_base' => 0,
            ],
            [
                'name' => 'psi',
                'symbol' => 'psi',
                'uom_quantity_kind_id' => $kinds['pressure'],
                'system_id' => $sys['us_customary'],
                'to_base_factor' => 0.0689475729, // 1 psi = 0.0689475729 bar
                'description' => 'pounds per square inch',
                'is_base' => 0,
            ],
            // Force / Torque
            [
                'name' => 'Newton',
                'symbol' => 'N',
                'uom_quantity_kind_id' => $kinds['force'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'Newton',
                'is_base' => 1,
            ],
            [
                'name' => 'kilonewton',
                'symbol' => 'kN',
                'uom_quantity_kind_id' => $kinds['force'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000, // 1 kN = 1000 N
                'description' => 'kilonewton',
                'is_base' => 0,
            ],
            [
                'name' => 'kilogram-force',
                'symbol' => 'kgf',
                'uom_quantity_kind_id' => $kinds['force'],
                'system_id' => $sys['non_si_metric'],
                'to_base_factor' => 9.80665, // 1 kgf = 9.80665 N
                'description' => 'kilogram-force',
                'is_base' => 0,
            ],
            // Energy / Work
            [
                'name' => 'Joule',
                'symbol' => 'J',
                'uom_quantity_kind_id' => $kinds['energy'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1,
                'description' => 'Joule',
                'is_base' => 1,
            ],
            [
                'name' => 'kilojoule',
                'symbol' => 'kJ',
                'uom_quantity_kind_id' => $kinds['energy'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1000, // 1 kJ = 1000 J
                'description' => 'kilojoule',
                'is_base' => 0,
            ],
            [
                'name' => 'kilowatt-hour',
                'symbol' => 'kWh',
                'uom_quantity_kind_id' => $kinds['energy'],
                'system_id' => $sys['practical'],
                'to_base_factor' => 3600000, // 1 kwH = 3,600,000 J
                'description' => 'kilowatt-hour',
                'is_base' => 0,
            ],
            // Frequency / Rotation
            [
                'name' => 'revolutions per minute',
                'symbol' => 'RPM',
                'uom_quantity_kind_id' => $kinds['frequency'],
                'system_id' => $sys['non_si_metric'],
                'to_base_factor' => 1, // is_base
                'description' => 'revolutions per minute',
                'is_base' => 1,
            ],
            [
                'name' => 'Hertz',
                'symbol' => 'Hz',
                'uom_quantity_kind_id' => $kinds['frequency'],
                'system_id' => $sys['si'],
                'to_base_factor' => 60, // 1 Hz= 60 RPM
                'description' => 'Hertz',
                'is_base' => 0,
            ],

            // Time / Duration
            [
                'name' => 'minutes',
                'symbol' => 'm',
                'uom_quantity_kind_id' => $kinds['time'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1, // is_base
                'description' => 'minutes',
                'is_base' => 1,
            ],
            [
                'name' => 'hours',
                'symbol' => 'hr',
                'uom_quantity_kind_id' => $kinds['time'],
                'system_id' => $sys['si'],
                'to_base_factor' => 60, // 1hr = 60 m
                'description' => 'Hours',
                'is_base' => 0,
            ],
            [
                'name' => 'seconds',
                'symbol' => 's',
                'uom_quantity_kind_id' => $kinds['time'],
                'system_id' => $sys['si'],
                'to_base_factor' => 0.0166667, // 1 s = 0.0166666667 m
                'description' => 'Seconds',
                'is_base' => 0,
            ],
            [
                'name' => 'days',
                'symbol' => 'day',
                'uom_quantity_kind_id' => $kinds['time'],
                'system_id' => $sys['si'],
                'to_base_factor' => 1440, // 1 day = 1440 m
                'description' => 'Days',
                'is_base' => 0,
            ],
        ];

        foreach ($units as $key => $unit) {
            CatalogUom::create($unit);
        }
    }
}

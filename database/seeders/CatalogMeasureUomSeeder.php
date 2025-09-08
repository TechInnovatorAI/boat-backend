<?php

namespace Database\Seeders;

use App\Models\CatalogMeasureUom;
use Illuminate\Database\Seeder;

class CatalogMeasureUomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $measureUoms = [
            // 'LOA'>OK
            [
                'id' => 1,
                'catalog_measure_id' => 1, // 'LOA' > ['m','ft'],
                'catalog_uom_id' => 8, // 'm'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 2,
                'catalog_measure_id' => 1, // 'LOA' > ['m','ft'],
                'catalog_uom_id' => 9, // 'ft',
                'is_default_for_measure' => 0,
            ],
            // 'LWL'>OK
            [
                'id' => 3,
                'catalog_measure_id' => 2, // 'LWL' => ['m','ft'],
                'catalog_uom_id' => 8, // m,
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 4,
                'catalog_measure_id' => 2, // 'LWL' => ['m','ft'],
                'catalog_uom_id' => 9, // 'ft',
                'is_default_for_measure' => 0,
            ],
            // 'BEAM'>OK
            [
                'id' => 5,
                'catalog_measure_id' => 3, // 'BEAM'        => ['m','ft'],
                'catalog_uom_id' => 8, // m
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 6,
                'catalog_measure_id' => 3, // 'BEAM'        => ['m','ft'],
                'catalog_uom_id' => 9, // 'ft'
                'is_default_for_measure' => 0,
            ],
            //  'DRAFT'>OK
            [
                'id' => 7,
                'catalog_measure_id' => 4, //  'DRAFT'       => ['m','ft'],
                'catalog_uom_id' => 8, // m
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 8,
                'catalog_measure_id' => 4, // 'DRAFT'       => ['m','ft'],
                'catalog_uom_id' => 9, // 'ft'
                'is_default_for_measure' => 0,
            ],
            // 'AIR_DRAFT'>OK
            [
                'id' => 9,
                'catalog_measure_id' => 5, // 'AIR_DRAFT'  => ['m','ft'],
                'catalog_uom_id' => 8, // m
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 10,
                'catalog_measure_id' => 5, // 'AIR_DRAFT'  => ['m','ft'],
                'catalog_uom_id' => 9, // 'ft'
                'is_default_for_measure' => 0,
            ],
            // 'DISP'>OK
            [
                'id' => 11,
                'catalog_measure_id' => 6, // 'DISP'        => ['kg','t'],
                'catalog_uom_id' => 14, // 'kg'
                'is_default_for_measure' => 0,
            ],
            [
                'id' => 12,
                'catalog_measure_id' => 6, // 'DISP'        => ['kg','t'],
                'catalog_uom_id' => 15, // 't'
                'is_default_for_measure' => 0,
            ],
            // 'BALLAST'>OK
            [
                'id' => 13,
                'catalog_measure_id' => 7, // 'BALLAST'     => ['kg','t'],
                'catalog_uom_id' => 14, // 'kg'
                'is_default_for_measure' => 0,
            ],
            [
                'id' => 14,
                'catalog_measure_id' => 7, // 'BALLAST'     => ['kg','t'],
                'catalog_uom_id' => 15, // 't'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            // 'SAIL_AREA'>OK
            [
                'id' => 15,
                'catalog_measure_id' => 8, // 'SAIL_AREA'   => ['m2','ft2'],
                'catalog_uom_id' => 35, // 'm2'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 16,
                'catalog_measure_id' => 8, // 'SAIL_AREA'   => ['m2','ft2'],
                'catalog_uom_id' => 37, // 'ft2'
                'is_default_for_measure' => 0,
            ],
            // 'FUEL_CAP'>OK
            [
                'id' => 17,
                'catalog_measure_id' => 9, // 'FUEL_CAP'    => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 19, // 'L'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 18,
                'catalog_measure_id' => 9, // 'FUEL_CAP'    => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 21, // 'gal_us'
                'is_default_for_measure' => 0,
            ],
            [
                'id' => 19,
                'catalog_measure_id' => 9, // 'FUEL_CAP'    => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 22, // 'gal_imp'
                'is_default_for_measure' => 0,
            ],
            // 'WATER_CAP'>OK
            [
                'id' => 20,
                'catalog_measure_id' => 10, // 'WATER_CAP'   => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 19, // 'L'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 21,
                'catalog_measure_id' => 10, // 'WATER_CAP'   => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 21, // 'gal_us'
                'is_default_for_measure' => 0,
            ],
            [
                'id' => 22,
                'catalog_measure_id' => 10, // 'WATER_CAP'   => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 22, // 'gal_imp'
                'is_default_for_measure' => 0,
            ],
            // 'HOLDING_CAP'>OK
            [
                'id' => 23,
                'catalog_measure_id' => 11, // 'HOLDING_CAP' => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 19, // 'L'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 24,
                'catalog_measure_id' => 11, // 'HOLDING_CAP' => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 21, // 'gal_us'
                'is_default_for_measure' => 0,
            ],
            [
                'id' => 25,
                'catalog_measure_id' => 11, // 'HOLDING_CAP' => ['L','gal_us','gal_imp'],
                'catalog_uom_id' => 22, // 'gal_imp'
                'is_default_for_measure' => 0,
            ],
            // 'CRUISE_SPD'>OK
            [
                'id' => 26,
                'catalog_measure_id' => 12, // 'CRUISE_SPD'  => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 27, // 'kn'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            [
                'id' => 27,
                'catalog_measure_id' => 12, // 'CRUISE_SPD'  => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 28, // 'km/h'
                'is_default_for_measure' => 0,
            ],  [
                'id' => 28,
                'catalog_measure_id' => 12, // 'CRUISE_SPD'  => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 30, // 'mi/h'
                'is_default_for_measure' => 0,
            ],
            // 'MAX_SPD'>OK
            [
                'id' => 29,
                'catalog_measure_id' => 13, // 'MAX_SPD'     => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 27, // 'kn'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],  [
                'id' => 30,
                'catalog_measure_id' => 13, // 'MAX_SPD'     => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 28, // 'km/h'
                'is_default_for_measure' => 0,
            ],  [
                'id' => 31,
                'catalog_measure_id' => 13, // 'MAX_SPD'     => ['kn','km/h','mi/h'],
                'catalog_uom_id' => 30, // 'mi/h'
                'is_default_for_measure' => 0,
            ],
            // 'RANGE'>OK
            [
                'id' => 32,
                'catalog_measure_id' => 14, // 'RANGE'       => ['nm','km','mi'],
                'catalog_uom_id' => 12, // 'nm'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],  [
                'id' => 33,
                'catalog_measure_id' => 14, // 'RANGE'       => ['nm','km','mi'],
                'catalog_uom_id' => 10, // 'km'
                'is_default_for_measure' => 0,
            ],  [
                'id' => 34,
                'catalog_measure_id' => 14, // 'RANGE'       => ['nm','km','mi'],
                'catalog_uom_id' => 13, // 'mi'
                'is_default_for_measure' => 0,
            ],
            // 'ENG_POWER'>OK
            [
                'id' => 35,
                'catalog_measure_id' => 15, // 'ENG_POWER'   => ['kW','hp'],
                'catalog_uom_id' => 31, // 'kw'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],  [
                'id' => 36,
                'catalog_measure_id' => 15, // 'ENG_POWER'   => ['kW','hp'],
                'catalog_uom_id' => 34, // 'hp'
                'is_default_for_measure' => 0,
            ],
            // 'BERTHS'>OK
            [
                'id' => 37,
                'catalog_measure_id' => 16, // 'BERTHS'      => ['ea'],
                'catalog_uom_id' => 26, // 'ea'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],
            // CABINS>OK
            [
                'id' => 38,
                'catalog_measure_id' => 17, // 'CABINS'      => ['ea'],
                'catalog_uom_id' => 26, // 'ea'
                'is_default_for_measure' => '1', // default display NOT default UOM base storage
            ],
            // 'LENGTH'>OK
            [
                'id' => 39,
                'catalog_measure_id' => 18, // 'LENGTH'   => ['m','ft', 'nm'],
                'catalog_uom_id' => 8, // 'm'
                'is_default_for_measure' => 1, // default display NOT default UOM base storage
            ],  [
                'id' => 40,
                'catalog_measure_id' => 18, // 'LENGTH'   => ['m','ft', 'nm'],
                'catalog_uom_id' => 9, // 'ft'
                'is_default_for_measure' => 0,
            ],

        ];

        foreach ($measureUoms as $key => $measureUom) {
            CatalogMeasureUom::create($measureUom);
        }
    }
}

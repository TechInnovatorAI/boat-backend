<?php

namespace Database\Seeders;

use App\Models\CatalogMeasureModel;
use App\Models\SpcNodeType;
use App\Models\Yacht;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CatalogMeasureModelSeeder extends Seeder
{


    public function run(): void
    {
        // Delete all rows and reset ID counter
        CatalogMeasureModel::query()->delete();
        DB::statement('ALTER TABLE catalog_measure_models AUTO_INCREMENT = 1');

        $modelMeasures = [
            // Yacht
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 1, // 'LOA' > ['m','ft'],

            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 2, // 'LWL' => ['m','ft'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 3, // 'BEAM'        => ['m','ft'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 4, // 'DRAFT'       => ['m','ft'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 5, // 'AIR_DRAFT'  => ['m','ft'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 6, // 'DISP'        => ['kg','t'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 7, // 'BALLAST'     => ['kg','t'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 8, // 'SAIL_AREA'   => ['m2','ft2'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 9, // 'FUEL_CAP'    => ['L','gal_us','gal_imp'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 10, // 'WATER_CAP'   => ['L','gal_us','gal_imp'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 11, // 'HOLDING_CAP' => ['L','gal_us','gal_imp'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 12, // 'CRUISE_SPD'  => ['kn','km/h','mi/h'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 13, // 'MAX_SPD'     => ['kn','km/h','mi/h'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 14, // 'RANGE'       => ['nm','km','mi'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 15, // 'ENG_POWER'   => ['kW','hp'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 16, // 'BERTHS'      => ['ea'],
            ],
            [
                'typable_type' => yacht::class,
                'typable_id'  => null,
                'catalog_measure_id' => 17, // 'CABINS'      => ['ea'],
            ],
            // SpcNodeTypes
            // SpcNode>Liferaft
            [
                'typable_type' => SpcNodeType::class,
                'typable_id' => 1, // Liferaft
                'catalog_measure_id' => 17, // 'COUNT',
            ],
            [
                'typable_type' => SpcNodeType::class,
                'typable_id' => 1, // Liferaft
                'catalog_measure_id' => 18, // 'LENGTH'
            ],
            [
                'typable_type' => SpcNodeType::class,
                'typable_id' => 1, // Liferaft
                'catalog_measure_id' => 19, // 'LENGTH'      => ['ea'],
            ],
            [
                'typable_type' => SpcNodeType::class,
                'typable_id' => 1, // Liferaft
                'catalog_measure_id' => 21, // 'LENGTH'      => ['ea'],
            ],

            // Engine Spc Nodes
            [
                'typable_type' => SpcNodeType::class,
                'typable_id' => 2, // Engine
                'catalog_measure_id' => 15, // 'ENG POWER'      => ['kw'],
            ]
        ];

        foreach ($modelMeasures as $key => $modelMeasure) {
            CatalogMeasureModel::create($modelMeasure);
        }
    }
}
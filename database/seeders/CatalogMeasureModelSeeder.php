<?php

namespace Database\Seeders;

use App\Models\CatalogMeasureModel;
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
                'model_type' => 'yacht',
                'catalog_measure_id' => '1', // 'LOA' > ['m','ft'],

            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '2', // 'LWL' => ['m','ft'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '3', // 'BEAM'        => ['m','ft'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '4', // 'DRAFT'       => ['m','ft'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '5', // 'AIR_DRAFT'  => ['m','ft'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '6', // 'DISP'        => ['kg','t'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '7', // 'BALLAST'     => ['kg','t'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '8', // 'SAIL_AREA'   => ['m2','ft2'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '9', // 'FUEL_CAP'    => ['L','gal_us','gal_imp'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '10', // 'WATER_CAP'   => ['L','gal_us','gal_imp'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '11', // 'HOLDING_CAP' => ['L','gal_us','gal_imp'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '12', // 'CRUISE_SPD'  => ['kn','km/h','mi/h'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '13', // 'MAX_SPD'     => ['kn','km/h','mi/h'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '14', // 'RANGE'       => ['nm','km','mi'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '15', // 'ENG_POWER'   => ['kW','hp'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '16', // 'BERTHS'      => ['ea'],
            ],
            [
                'model_type' => 'yacht',
                'catalog_measure_id' => '17', // 'CABINS'      => ['ea'],
            ],
            // Yacht System Nodes
            [
                'model_type' => 'YachtSystemNode',
                'catalog_measure_id' => '17', // 'COUNT'      => ['ea'],
            ],
            [
                'model_type' => 'YachtSystemNode',
                'catalog_measure_id' => '18', // 'LENGTH'      => ['ea'],
            ],
        ];

        foreach ($modelMeasures as $key => $modelMeasure) {
            CatalogMeasureModel::create($modelMeasure);
        }
    }
}
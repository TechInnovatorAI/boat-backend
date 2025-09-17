<?php

namespace Database\Seeders;

use App\Models\CatalogMeasure;
use App\Models\ReqItem;
use App\Models\ReqGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogMeasureSeeder extends Seeder
{
    public function run(): void
    {
        $yachtMeasures = [
            [
                'id'             => 1,
                'symbol'         => 'LOA',
                'name'           => 'Length Overall',
                'description'    => 'Overall length including overhangs',
                'base_uom_id'    => 8, // m
                'decimal_places' => 3,
            ],
            [
                'id' => 2,
                'symbol'         => 'LWL',
                'name'           => 'Length on Waterline',
                'description'    => 'Length at the waterline.',
                'base_uom_id'    => 8, // m
                'decimal_places' => 3,
            ],
            [
                'id' => 3,
                'symbol'         => 'BEAM',
                'name'           => 'Beam (Max Width)',
                'description'    => 'Maximum width of the hull.',
                'base_uom_id'    => 8, // m
                'decimal_places' => 3,
            ],
            [
                'id' => 4,
                'symbol'         => 'DRAFT',
                'name'           => 'Draft',
                'description'    => 'Vertical distance from waterline to keel bottom.',
                'base_uom_id'    => 8, // m
                'decimal_places' => 3,
            ],
            [
                'id' => 5,
                'symbol'         => 'AIR_DRAFT',
                'name'           => 'Air Draft',
                'description'    => 'Vertical clearance needed above the waterline.',
                'base_uom_id'    => 8, // m
                'decimal_places' => 3,
            ],
            [
                'id' => 6,
                'symbol'         => 'DISP',
                'name'           => 'Displacement',
                'description'    => 'Vessel displacement (weight).',
                'base_uom_id'    => 14,  //'kg',
                'decimal_places' => 1,
            ],
            [
                'id' => 7,
                'symbol'         => 'BALLAST',
                'name'           => 'Ballast',
                'description'    => 'Ballast weight.',
                'base_uom_id'    => 14,  //'kg',
                'decimal_places' => 1,
            ],
            [
                'id' => 8,
                'symbol'         => 'AREA_SAIL',
                'name'           => 'Sail Area',
                'description'    => 'Total sail area.',
                'base_uom_id'    => 35, //'m2',
                'decimal_places' => 1,
            ],
            [
                'id' => 9,
                'symbol'         => 'CAP_FUEL',
                'name'           => 'Fuel Capacity',
                'description'    => 'Total fuel capacity.',
                'base_uom_id'    => 19, // 'L',
                'decimal_places' => 1,
            ],
            [
                'id' => 10,
                'symbol'         => 'CAP_WATER',
                'name'           => 'Fresh Water Capacity',
                'description'    => 'Potable/fresh water tank capacity.',
                'base_uom_id'    => 19, // 'L',
                'decimal_places' => 1,
            ],
            [
                'id' => 11,
                'symbol'         => 'CAP_HOLDING',
                'name'           => 'Holding Tank Capacity',
                'description'    => 'Black/grey water holding tank capacity.',
                'base_uom_id'    => 19, // 'L',
                'decimal_places' => 1,
            ],
            [
                'id' => 12,
                'symbol'         => 'SPD_CRUISE',
                'name'           => 'Cruising Speed',
                'description'    => 'Typical cruising speed.',
                'base_uom_id'    => 27, // 'kn', // adjust to 'kt' if your UoM uses that symbol
                'decimal_places' => 1,
            ],
            [
                'id' => 13,
                'symbol'         => 'SPD_MAX',
                'name'           => 'Maximum Speed',
                'description'    => 'Top speed.',
                'base_uom_id'    => 27, // 'kn',
                'decimal_places' => 1,
            ],
            [
                'id' => 14,
                'symbol'         => 'RANGE',
                'name'           => 'Range',
                'description'    => 'Cruising range on full tanks.',
                'base_uom_id'    => 12, // 'nm',
                'decimal_places' => 0,
            ],
            [
                'id' => 15,
                'symbol'         => 'POWER_ENG',
                'name'           => 'Engine Power (Total)',
                'description'    => 'Total installed propulsion power.',
                'base_uom_id'    => 31, // 'kW',
                'decimal_places' => 0,
            ],
            [
                'id' => 16,
                'symbol'         => 'COUNT_BERTHS',
                'name'           => 'Berths',
                'description'    => 'Number of sleeping berths.',
                'base_uom_id'    => 26, // 'ea',
                'decimal_places' => 0,
            ],
            [
                'id' => 17,
                'symbol'         => 'COUNT',
                'name'           => 'Count',
                'description'    => 'Count of items.',
                'base_uom_id'    => 26, // 'ea',
                'decimal_places' => 0,
            ],
            [
                'id' => 18,
                'symbol'         => 'LENGTH',
                'name'           => 'Length',
                'description'    => 'Length of item.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 3,
            ],
            [
                'id' => 19,
                'symbol'         => 'CAP_PASSENGER',
                'name'           => 'Passenger Capacity',
                'description'    => 'Capacity to carry passengers .',
                'base_uom_id'    => 26, // 'ea',
                'decimal_places' => 0,
            ],
            [
                'id' => 21,
                'symbol'         => 'LENGTH_INFLATED',
                'name'           => 'Inflated length',
                'description'    => 'Length given device is inflated.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],
            [
                'id' => 22,
                'symbol'         => 'LENGTH_WIDTH_INFLATED',
                'name'           => 'Inflated width',
                'description'    => 'Width given device is inflated.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],
            [
                'id' => 23,
                'symbol'         => 'LENGTH_HEIGHT_INFLATED',
                'name'           => 'Inflated height',
                'description'    => 'Height given device is inflated.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],
            [
                'id' => 24,
                'symbol'         => 'LENGTH_PACKED',
                'name'           => 'Packed length',
                'description'    => 'Length given device is packed.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],
            [
                'id' => 25,
                'symbol'         => 'LENGTH_WIDTH_PACKED',
                'name'           => 'Packed width',
                'description'    => 'Width given device is packed.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],
            [
                'id' => 26,
                'symbol'         => 'LENGTH_HEIGHT_PACKED',
                'name'           => 'Packed height',
                'description'    => 'Height given device is inflated.',
                'base_uom_id'    => 8, // 'm',
                'decimal_places' => 0,
            ],

        ];

        foreach ($yachtMeasures as $key => $yachtMeasure) {
            CatalogMeasure::create($yachtMeasure);
        }
    }
}

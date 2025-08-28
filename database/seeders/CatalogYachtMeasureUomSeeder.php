<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CatalogYachtMeasureUomSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Map: measure symbol => allowed UoM symbols
        $map = [
            'LOA'         => ['m','ft'],
            'LWL'         => ['m','ft'],
            'BEAM'        => ['m','ft'],
            'DRAFT'       => ['m','ft'],
            'AIR_DRAFT'   => ['m','ft'],
            'DISP'        => ['kg','t'],
            'BALLAST'     => ['kg','t'],
            'SAIL_AREA'   => ['m2','ft2'],
            'FUEL_CAP'    => ['L','gal_us','gal_imp'],
            'WATER_CAP'   => ['L','gal_us','gal_imp'],
            'HOLDING_CAP' => ['L','gal_us','gal_imp'],
            'CRUISE_SPD'  => ['kn','km/h','mi/h'],
            'MAX_SPD'     => ['kn','km/h','mi/h'],
            'RANGE'       => ['nm','km','mi'],
            'ENG_POWER'   => ['kW','hp'],
            'BERTHS'      => ['ea'],
            'CABINS'      => ['ea'],
        ];

        $uomId = function (string $symbol): int {
            $id = DB::table('catalog_uoms')->where('symbol', $symbol)->value('id');
            if (!$id) {
                throw new \RuntimeException("catalog_uoms.symbol '{$symbol}' not found. Seed UoMs first or adjust.");
            }
            return (int) $id;
        };

        foreach ($map as $measureSymbol => $uomSymbols) {
            $measureId = DB::table('catalog_yacht_measures')->where('symbol', $measureSymbol)->value('id');
            if (!$measureId) {
                throw new \RuntimeException("catalog_yacht_measures.symbol '{$measureSymbol}' not found. Seed measures first.");
            }

            foreach ($uomSymbols as $sym) {
                $cid = $uomId($sym);

                DB::table('catalog_yacht_measure_uoms')->updateOrInsert(
                    [
                        'catalog_yacht_measure_id' => $measureId,
                        'catalog_uom_id'           => $cid,
                    ],
                    [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}

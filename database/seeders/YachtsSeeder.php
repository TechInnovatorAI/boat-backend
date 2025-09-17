<?php

namespace Database\Seeders;

use App\Models\Yacht;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Yacht::query()->delete();

        $yachts = [

            [
                'id' => 1,
                'user_id' => 3,
                'name' => 'Llanreath',
                'item_id' => 4,
           //     'spc_node_type_id' => 1,
                'build_date' => Carbon::create('2025', '05', '11'),
                'country_id' => 235,
            ],

        ];

        foreach ($yachts as $key => $yacht) {
            Yacht::create($yacht);
        }
    }
}

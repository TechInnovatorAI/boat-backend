<?php

namespace Database\Seeders;

use App\Models\Yacht;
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
                'model_id' => 1,
                'item_id' => 4,
                'type_id' => 1,
                'build_date' => \Carbon\Carbon::create('2025', '05', '11'),
                'country_id' => 235,
            ],

        ];

        foreach ($yachts as $key => $yacht) {
            Yacht::create($yacht);
        }
    }
}

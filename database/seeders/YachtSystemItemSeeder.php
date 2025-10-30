<?php

namespace Database\Seeders;

use App\Models\Yacht;
use App\Models\YachtSystemItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtSystemItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\YachtSystemItem::query()->delete();

        $yachtSystemItems = [

            [
                'id' => 1,
                'yacht_system_id' => 2, // calls the id of the unique yacht/system combination
                'item_id' => 1, // item that forms part of a system e.g. engine is assigned to propulsion
            ],

        ];

        foreach ($yachtSystemItems as $key => $yachtSystemItem) {
            YachtSystemItem::create($yachtSystemItem);
        }
    }
}

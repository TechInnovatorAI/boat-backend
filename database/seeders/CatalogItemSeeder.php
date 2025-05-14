<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\Clause;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogItemSeeder extends Seeder
{
    public function run(): void
    {
        CatalogItem::query()->delete();

        $catalogItems = [
            [
                'id' => 1,
                'name' => 'Gardner, 8L3XB',
                'make_id' => 2,
                'model_id' => 3,
                'type_id' => 2,
                'system_id' => 1,
            ],

            [
                'id' => 2,
                'name' => 'Bering 65',
                'make_id' => 1,
                'model_id' => 1,
                'type_id' => 1,
            ],

            [
                'id' => 3,
                'name' => 'Bering 72',
                'make_id' => 1,
                'model_id' => 2,
                'type_id' => 1,
            ],

            [
                'id' => 4,
                'name' => 'Milford Haven Pilot Boat',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'type_id' => 1, // yacht
            ],

        ];

        foreach ($catalogItems as $key => $catalogItem) {
            CatalogItem::create($catalogItem);

        }
    }
}

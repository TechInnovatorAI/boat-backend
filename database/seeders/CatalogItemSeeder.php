<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\SpcNodeType;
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
                'name' => 'Gardner, 8L3B',
                'make_id' => 2,
                'model_id' => 3,
                'spc_node_type_id' => 2, // can be deleted - replaced by specification_node_id
                'system_id' => 1,// can be deleted - replaced by specification_node_id which traces to systems.
            ],
            [
                'id' => 2,
                'name' => 'Bering 65',
                'make_id' => 1,
                'model_id' => 1,
                'spc_node_type_id' => 1,
            ],

            [
                'id' => 3,
                'name' => 'Bering 72',
                'make_id' => 1,
                'model_id' => 2,
                'spc_node_type_id' => 1,
            ],
            [
                'id' => 4,
                'name' => 'Milford Haven Pilot Boat',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'spc_node_type_id' => 1, // yacht
            ],
            [
                'id' => 5,
                'name' => 'Milford Haven Pilot Boat',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'spc_node_type_id' => 1, // yacht
            ],
            [
                'id' => 6,
                'name' => 'Air Inlet Manifold Assembly (L3/14/78)',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'spc_node_type_id' => 1, // yacht
            ],
            [
                'id' => 7,
                'name' => 'Air Inlet Manifold Assembly (L3/14/13)',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'spc_node_type_id' => 1, // yacht
            ],
            [
                'id' => 8,
                'name' => 'Air Inlet Manifold Assembly (L3/14/14)',
                'make_id' => 3, // custom
                'model_id' => 4, // custom
                'spc_node_type_id' => 1, // yacht
            ],
        ];

        foreach ($catalogItems as $key => $catalogItem) {
            CatalogItem::create($catalogItem);

        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpcNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('spc_nodes')->delete();

        DB::table('spc_nodes')->insert([
            [
                'id' => 1,
                'spc_node_type_id' => 1,
                'spc_group_id' => 2,
                'parent_id' => null,
                'catalog_item_id' => 1,
                'sort_order' => 0
            ],
            [
                'id' => 2,
                'spc_node_type_id' => 1,
                'spc_group_id' => 2,
                'parent_id' => 1,
                'catalog_item_id' => 2,
                'sort_order' => 1
            ],
            [
                'id' => 3,
                'spc_group_id' => 2,
                'spc_node_type_id' => 1,
                'parent_id' => 2,
                'catalog_item_id' => 2,
                'sort_order' => 1
            ],
            [
                'id' => 4,
                'spc_group_id' => 2,
                'spc_node_type_id' => 1,
                'parent_id' => 1,
                'catalog_item_id' => 3,
                'sort_order' => 2
            ],
            [
                'id' => 5,
                'spc_group_id' => 2,
                'spc_node_type_id' => 1,
                'parent_id' => 1,
                'catalog_item_id' => 4,
                'sort_order' => 3
            ],
            [
                'id' => 6,
                'spc_group_id' => 2,
                'spc_node_type_id' => 1,
                'parent_id' => 1,
                'catalog_item_id' => 4,
                'sort_order' => 4
            ],
        ]);
    }
}
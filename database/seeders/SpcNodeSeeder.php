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
            ['id' => 1, 'spc_group_id' => 4, 'parent_id' => null, 'node' => 'Radar', 'sort_order' => 0],
            ['id' => 2, 'spc_group_id' => 4, 'parent_id' => null, 'node' => 'Depth Finder', 'sort_order' => 1],
            ['id' => 3, 'spc_group_id' => 4, 'parent_id' => null, 'node' => 'AIS', 'sort_order' => 2],
            ['id' => 4, 'spc_group_id' => 2, 'parent_id' => null, 'node' => 'Gardner 8L31', 'sort_order' => 0],
        ]);
    }
}
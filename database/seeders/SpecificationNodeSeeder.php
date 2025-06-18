<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecificationNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('specification_nodes')->delete();

        DB::table('specification_nodes')->insert([
            ['id' => 1, 'specification_source_id' => 4, 'parent_id' => null, 'node' => 'Radar', 'sort_order' => 0],
            ['id' => 2, 'specification_source_id' => 4, 'parent_id' => null, 'node' => 'Depth Finder', 'sort_order' => 1],
            ['id' => 3, 'specification_source_id' => 4, 'parent_id' => null, 'node' => 'AIS', 'sort_order' => 2],
        ]);
    }
}

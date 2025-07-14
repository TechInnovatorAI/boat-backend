<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqSpecNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('req_spec_nodes')->delete();

        DB::table('req_spec_nodes')->insert([
           // swiss yacht regs
            ['id' => 1, 'req_spec_item_id' => 1, 'parent_id' => null, 'node' => 'Titel', 'sort_order' => 0],
            ['id' => 2, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Section 1', 'sort_order' => 1],
            ['id' => 3, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 1', 'sort_order' => 2],
            ['id' => 4, 'req_spec_item_id' => 1, 'parent_id' => 3, 'node' => '1.1', 'sort_order' => 1],
            ['id' => 5, 'req_spec_item_id' => 1, 'parent_id' => 3, 'node' => '1.2', 'sort_order' => 2],
            ['id' => 6, 'req_spec_item_id' => 1, 'parent_id' => 3, 'node' => '1.3', 'sort_order' => 3],
            ['id' => 7, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Section 2', 'sort_order' => 3],
            ['id' => 8, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 2', 'sort_order' => 4],
            ['id' => 9, 'req_spec_item_id' => 1, 'parent_id' => 8, 'node' => '2.1', 'sort_order' => 1],
            ['id' => 10, 'req_spec_item_id' => 1, 'parent_id' => 8, 'node' => '2.2', 'sort_order' => 2],
            ['id' => 11, 'req_spec_item_id' => 1, 'parent_id' => 8, 'node' => '2.3', 'sort_order' => 3],
            ['id' => 12, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 3', 'sort_order' => 5],
            ['id' => 13, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.1', 'sort_order' => 1],
            ['id' => 14, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2', 'sort_order' => 2],
            ['id' => 15, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.a', 'sort_order' => 3],
            ['id' => 16, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.b', 'sort_order' => 4],
            ['id' => 17, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.c', 'sort_order' => 5],
            ['id' => 18, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.d', 'sort_order' => 6],
            ['id' => 19, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.e', 'sort_order' => 7],
            ['id' => 20, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.f', 'sort_order' => 8],
            ['id' => 21, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.2.g', 'sort_order' => 9],
            ['id' => 22, 'req_spec_item_id' => 1, 'parent_id' => 12, 'node' => '3.3', 'sort_order' => 10],
            ['id' => 23, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 4', 'sort_order' => 6],
            ['id' => 24, 'req_spec_item_id' => 1, 'parent_id' => 23, 'node' => '4.1', 'sort_order' => 1],
            ['id' => 25, 'req_spec_item_id' => 1, 'parent_id' => 23, 'node' => '4.2', 'sort_order' => 2],
            ['id' => 26, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Section 3', 'sort_order' => 7],
            ['id' => 27, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 5', 'sort_order' => 8],
            ['id' => 28, 'req_spec_item_id' => 1, 'parent_id' => 27, 'node' => '5.1', 'sort_order' => 1],
            ['id' => 29, 'req_spec_item_id' => 1, 'parent_id' => 27, 'node' => '5.1.a', 'sort_order' => 1],
            ['id' => 30, 'req_spec_item_id' => 1, 'parent_id' => 27, 'node' => '5.1.b', 'sort_order' => 3],
            ['id' => 31, 'req_spec_item_id' => 1, 'parent_id' => 27, 'node' => '5.1.c', 'sort_order' => 4],
            ['id' => 32, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 6', 'sort_order' => 9],
            ['id' => 33, 'req_spec_item_id' => 1, 'parent_id' => 32, 'node' => '6.1', 'sort_order' => 1],
            ['id' => 34, 'req_spec_item_id' => 1, 'parent_id' => 32, 'node' => '6.2', 'sort_order' => 2],
            ['id' => 35, 'req_spec_item_id' => 1, 'parent_id' => 32, 'node' => '6.3', 'sort_order' => 3],
            ['id' => 36, 'req_spec_item_id' => 1, 'parent_id' => 1, 'node' => 'Art. 7', 'sort_order' => 10],
            ['id' => 37, 'req_spec_item_id' => 1, 'parent_id' => 36, 'node' => '7.1', 'sort_order' => 1],
            ['id' => 38, 'req_spec_item_id' => 1, 'parent_id' => 36, 'node' => '7.2', 'sort_order' => 2],
            // equipment for swiss yachts
            ['id' => 39, 'req_spec_item_id' => 2, 'parent_id' => null, 'node' => 'TItel', 'sort_order' => 1],
            ['id' => 40, 'req_spec_item_id' => 2, 'parent_id' => 39, 'node' => 'Part A', 'sort_order' => 2],
            ['id' => 41, 'req_spec_item_id' => 2, 'parent_id' => 40, 'node' => 'A.1', 'sort_order' => 2],
            ['id' => 42, 'req_spec_item_id' => 2, 'parent_id' => 40, 'node' => 'A.2', 'sort_order' => 2],
            ['id' => 43, 'req_spec_item_id' => 2, 'parent_id' => 40, 'node' => 'A.3', 'sort_order' => 2],
            ['id' => 44, 'req_spec_item_id' => 2, 'parent_id' => 40, 'node' => 'A.4', 'sort_order' => 2],
            ['id' => 45, 'req_spec_item_id' => 2, 'parent_id' => 40, 'node' => 'A.5', 'sort_order' => 2],


        ]);
    }
}

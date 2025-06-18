<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RequirementTextNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('requirement_text_nodes')->delete();

        DB::table('requirement_text_nodes')->insert([
            ['id' => 1, 'requirement_source_id' => 1, 'parent_id' => null, 'node' => 'Titel', 'sort_order' => 0],
            ['id' => 2, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Section 1', 'sort_order' => 1],
            ['id' => 3, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 1', 'sort_order' => 2],
            ['id' => 4, 'requirement_source_id' => 1, 'parent_id' => 3, 'node' => '1.1', 'sort_order' => 1],
            ['id' => 5, 'requirement_source_id' => 1, 'parent_id' => 3, 'node' => '1.2', 'sort_order' => 2],
            ['id' => 6, 'requirement_source_id' => 1, 'parent_id' => 3, 'node' => '1.3', 'sort_order' => 3],
            ['id' => 7, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Section 2', 'sort_order' => 3],
            ['id' => 8, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 2', 'sort_order' => 4],
            ['id' => 9, 'requirement_source_id' => 1, 'parent_id' => 8, 'node' => '2.1', 'sort_order' => 1],
            ['id' => 10, 'requirement_source_id' => 1, 'parent_id' => 8, 'node' => '2.2', 'sort_order' => 2],
            ['id' => 11, 'requirement_source_id' => 1, 'parent_id' => 8, 'node' => '2.3', 'sort_order' => 3],
            ['id' => 12, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 3', 'sort_order' => 5],
            ['id' => 13, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.1', 'sort_order' => 1],
            ['id' => 14, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2', 'sort_order' => 2],
            ['id' => 15, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.a', 'sort_order' => 3],
            ['id' => 16, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.b', 'sort_order' => 4],
            ['id' => 17, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.c', 'sort_order' => 5],
            ['id' => 18, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.d', 'sort_order' => 6],
            ['id' => 19, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.e', 'sort_order' => 7],
            ['id' => 20, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.f', 'sort_order' => 8],
            ['id' => 21, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.2.g', 'sort_order' => 9],
            ['id' => 22, 'requirement_source_id' => 1, 'parent_id' => 12, 'node' => '3.3', 'sort_order' => 10],
            ['id' => 23, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 4', 'sort_order' => 6],
            ['id' => 24, 'requirement_source_id' => 1, 'parent_id' => 23, 'node' => '4.1', 'sort_order' => 1],
            ['id' => 25, 'requirement_source_id' => 1, 'parent_id' => 23, 'node' => '4.2', 'sort_order' => 2],
            ['id' => 26, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Section 3', 'sort_order' => 7],
            ['id' => 27, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 5', 'sort_order' => 8],
            ['id' => 28, 'requirement_source_id' => 1, 'parent_id' => 27, 'node' => '5.1', 'sort_order' => 1],
            ['id' => 29, 'requirement_source_id' => 1, 'parent_id' => 27, 'node' => '5.1.a', 'sort_order' => 1],
            ['id' => 30, 'requirement_source_id' => 1, 'parent_id' => 27, 'node' => '5.1.b', 'sort_order' => 3],
            ['id' => 31, 'requirement_source_id' => 1, 'parent_id' => 27, 'node' => '5.1.c', 'sort_order' => 4],
            ['id' => 32, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 6', 'sort_order' => 9],
            ['id' => 33, 'requirement_source_id' => 1, 'parent_id' => 32, 'node' => '6.1', 'sort_order' => 1],
            ['id' => 34, 'requirement_source_id' => 1, 'parent_id' => 32, 'node' => '6.2', 'sort_order' => 2],
            ['id' => 35, 'requirement_source_id' => 1, 'parent_id' => 32, 'node' => '6.3', 'sort_order' => 3],
            ['id' => 36, 'requirement_source_id' => 1, 'parent_id' => 1, 'node' => 'Art. 7', 'sort_order' => 10],
            ['id' => 37, 'requirement_source_id' => 1, 'parent_id' => 36, 'node' => '7.1', 'sort_order' => 1],
            ['id' => 38, 'requirement_source_id' => 1, 'parent_id' => 36, 'node' => '7.2', 'sort_order' => 2],
        ]);
    }
}

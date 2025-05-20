<?php

namespace Database\Seeders;

use App\Models\Clause;
use App\Models\RegulationClause;
use App\Models\DocumentNode;
use App\Models\Regulation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $documentNodes = [
            [
                'id' => '1',
                'documentable_type' => RegulationClause::class, // e.g., 'Regulation',
                'documentable_id' => 1,
                'node_type' => 'Chapter',
                'label' => '1',
                'parent_id' => null,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '2',
                'documentable_type' => RegulationClause::class,
                'documentable_id' => 2,
                'node_type' => 'Article',
                'label' => 'Art. 1',
                'parent_id' => 1,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '3',
                'documentable_type' => RegulationClause::class,
                'documentable_id' => 3,
                'node_type' => 'Clause',
                'label' => '1',
                'parent_id' => 2,
                'sort_order' => 2,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '4',
                'documentable_type' => RegulationClause::class,
                'documentable_id' => 3,
                'node_type' => 'Clause',
                'label' => '1',
                'parent_id' => 2,
                'sort_order' => 2,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($documentNodes as $key => $documentNode) {
            DocumentNode::create($documentNode);

        }
    }
}

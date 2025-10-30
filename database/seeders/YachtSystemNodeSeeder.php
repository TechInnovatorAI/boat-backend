<?php

namespace Database\Seeders;


use App\Models\YachtSystemNode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YachtSystemNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $yachtSystemNodes = [
            // Engine L1
            [
                // node info
                'id' => 1,
                'yacht_id' => 1,
                'spc_group_id' => 2, // Engines
                'spc_node_type_id' => 2, // Engine
                'parent_id' => null,
                'catalog_item_id' => 1,
                'node' => 'Main Engine',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            // Engine L2
            [
                // node info
                'id' => 2,
                'yacht_id' => 1,
                'spc_group_id' => 2, // Engines
                'spc_node_type_id' => 4, // Air Induction
                'parent_id' => 1,
                'catalog_item_id' => null,
                'node' => 'Air Induction Systems',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 3,
                'yacht_id' => 1,
                'spc_group_id' => 2, // Engines
                'spc_node_type_id' => 4, // Air Induction
                'parent_id' => 2,
                'catalog_item_id' => 6,
                'node' => 'Air Inlet Manifold Assembly',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 4,
                'yacht_id' => 1,
                'spc_group_id' => 2, // Engines
                'spc_node_type_id' => 4, // Air Induction
                'parent_id' => 2,
                'catalog_item_id' => 7,
                'node' => 'Manifold - Air Inlet - 2 block - Left hand, with 126ST, 106NU',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 5,
                'yacht_id' => 1,
                'spc_group_id' => 2, // Engines
                'spc_node_type_id' => 4, // Air Induction
                'parent_id' => 2,
                'catalog_item_id' => 8,
                'node' => 'Manifold - Air Inlet - 2 block - Left hand, with 126ST, 106NU',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            // Hull marking node
            [
                'id' => 6,
                'yacht_id' => 1,
                'spc_group_id' => 8, // Markings & Identification
                'spc_node_type_id' => 10, // Hull Markings
                'parent_id' => null,
                'catalog_item_id' => null,
                'node' => 'Markings',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 7,
                'yacht_id' => 1,
                'spc_group_id' => 8, // Markings & Identification
                'spc_node_type_id' => 10, // Hull Marking
                'parent_id' => 6,
                'catalog_item_id' => null,
                'node' => 'Llanreath',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 8,
                'yacht_id' => 1,
                'spc_group_id' => 8, // Markings & Identification
                'spc_node_type_id' => 10, // TO DO
                'parent_id' => 6,
                'catalog_item_id' => null,
                'node' => 'Basel',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            // Document > Registration Certificate
            [
                'id' => 9,
                'yacht_id' => 1,
                'spc_group_id' => 12, // Certificates
                'spc_node_type_id' => 9, // Yacht Registration Certificates
                'parent_id' => null,
                'catalog_item_id' => null,
                'node' => 'Swiss Yacht Certificate',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 10,
                'yacht_id' => 1,
                'spc_group_id' => 12, // Certificates
                'spc_node_type_id' => 9, // Yacht Registration Certificates
                'parent_id' => 9,
                'catalog_item_id' => null,
                'node' => 'LOA',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
            [
                'id' => 11,
                'yacht_id' => 1,
                'spc_group_id' => 12, // Certificates
                'spc_node_type_id' => 9, // Yacht Registration Certificates
                'parent_id' => 9,
                'catalog_item_id' => null,
                'node' => 'Richard',
                // clone info
                'source_spc_node_id' => null,
                'origin' => 'custom',
                'linkage' => null,
                'source_id' => null,
            ],
        ];

        foreach ($yachtSystemNodes as $node) {
            YachtSystemNode::create($node);

        }
    }
}

<?php

namespace Database\Seeders;


use App\Models\UserSystemNode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSystemNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {

        $userSystemNodes = [
            [
                'id' => 1,
                'spc_node_id' => 1,
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => null,
                'catalog_item_id' => 1,
                'node' => 'Main Engine',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'spc_node_id' => 1,
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 1,
                'catalog_item_id' => null,
                'node' => 'Air Induction Systems',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'spc_node_id' => 1,
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 2,
                'catalog_item_id' => 6,
                'node' => 'Air Inlet Manifold Assembly',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'spc_node_id' => 1,
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 2,
                'catalog_item_id' => 7,
                'node' => 'Manifold - Air Inlet - 2 block - Left hand, with 126ST, 106NU',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'spc_node_id' => 1,
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 2,
                'catalog_item_id' => 8,
                'node' => 'Manifold - Air Inlet - 2 block - Left hand, with 126ST, 106NU',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'spc_node_id' => 2, // Markings & Identification
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => null,
                'catalog_item_id' => null,
                'node' => 'Markings',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'spc_node_id' => 2, // Markings & Identification
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 6,
                'catalog_item_id' => null,
                'node' => 'Ship name',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'spc_node_id' => 3, // Markings & Identification
                'user_id' => 1,
                'yacht_id' => 1,
                'parent_id' => 6,
                'catalog_item_id' => null,
                'node' => 'Port of registry',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($userSystemNodes as $node) {
            UserSystemNode::create($node);

        }
    }
}

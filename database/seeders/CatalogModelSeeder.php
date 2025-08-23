<?php

namespace Database\Seeders;

use App\Models\CatalogModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;

class CatalogModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $catalogModels = [
            [
                'id' => '1',
                'company_id' => '6', // Bering
                'make_id' => 1, // Bering
                'spc_node_type_id' => 1, // Yacht
                'name' => '65',
            ],

            [
                'id' => '2',
                'company_id' => '6', // Bering
                'make_id' => 2, // Bering
                'spc_node_type_id' => 1, // Yacht
                'name' => '72',
            ],

            [
                'id' => '3',
                'company_id' => '7', // Gardner
                'make_id' => 1, // Gardner
                'spc_node_type_id' => 2, // Engine
                'name' => '8L3B',
            ],

            [
                'id' => '4',
                'company_id' => '1', // Custom
                'make_id' => 3, // Custom
                'spc_node_type_id' => 1, // Yacht (CAN BE REMOVED FROM this table??)
                'name' => 'Custom Yacht',
            ],
        ];

        foreach ($catalogModels as $key => $catalogModel) {
            CatalogModel::create($catalogModel);
        }
    }
}

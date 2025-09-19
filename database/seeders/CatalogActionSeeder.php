<?php

namespace Database\Seeders;

use App\Models\CatalogAction;
use App\Models\CatalogChecklist;
use Illuminate\Database\Seeder;

class CatalogActionSeeder extends Seeder
{
    public function run(): void
    {

        $actions = [
            [
                'id' => 1,
                'code' => 'ACTION_1',
                'name' => 'Test Action',
                'description' => 'Test Action',
                'sort_order' => 1,
                'is_active' => 1,            ],
        ];

        foreach ($actions as $action) {
            CatalogAction::create($action);
        }

    }
}

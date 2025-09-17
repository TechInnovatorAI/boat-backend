<?php

namespace Database\Seeders;

use App\Models\CatalogChecklist;
use App\Models\Checklist;
use App\Models\Yacht;
use Illuminate\Database\Seeder;

class ChecklistSeeder extends Seeder
{
    public function run(): void
    {

        $checklists = [
            [
                'id' => 1,
                'ownerable_type' => yacht::class,
                'ownerable_id' => 1,
                'name' => 'Dummy Startup Checklist',
                'description' => 'Dummy Startup Checklist',
                'catalog_checklist_id' => 1,
                'is_active' => 1,
            ],
        ];

        foreach ($checklists as $list) {
            Checklist::create($list);
        }

    }
}

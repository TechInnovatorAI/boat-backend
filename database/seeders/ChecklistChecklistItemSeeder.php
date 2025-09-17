<?php

namespace Database\Seeders;

use App\Models\CatalogChecklist;
use App\Models\Checklist;
use App\Models\ChecklistChecklistItem;
use App\Models\Yacht;
use Illuminate\Database\Seeder;

class ChecklistChecklistItemSeeder extends Seeder
{
    public function run(): void
    {

        $items = [
            [
                'id' => 1,
                'checklist_id' => 1,
                'item_id' => 1,
            ],
        ];

        foreach ($items as $item) {
            ChecklistCheckListItem::create($item);
        }

    }
}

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
                'item_id' => 1, // ITEM_1
                'sort_order' => 1,
            ],
            [
                'id' => 2,
                'checklist_id' => 1,
                'item_id' => 2, // ITEM_2
                'sort_order' => 3,
            ],
            [
                'id' => 3,
                'checklist_id' => 1,
                'item_id' => 3, //// ITEM_2
                'sort_order' => 2,
            ],
        ];

        foreach ($items as $item) {
            ChecklistCheckListItem::create($item);
        }

    }
}

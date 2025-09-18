<?php

namespace Database\Seeders;


use App\Models\ChecklistItem;
use App\Models\Yacht;
use App\Models\YachtSystemNode;
use Illuminate\Database\Seeder;

class ChecklistItemSeeder extends Seeder
{
    public function run(): void
    {

        $checklists = [
            [
                'id' => 1,
                'code' => 'ITEM_1',
                'label' => 'Item 1 label',
                'description' => 'Item 1 Description',
                'required' => 1,
                'targetable_type' => Yacht::class,
                'targetable_id' => 1, // Yacht > 'Llanreath'
                'catalog_measure_id' => 1,
            ],
            [
                'id' => 2,
                'code' => 'ITEM_3',
                'label' => 'Item 3 label',
                'description' => 'Item 3 Description',
                'required' => 1,
                'targetable_type' => YachtSystemNode::class,
                'targetable_id' => 8, // Markings > Port 'Basel'
            ],
            [
                'id' => 3,
                'code' => 'ITEM_2',
                'label' => 'Item 2 label',
                'description' => 'Item 2 Description',
                'required' => 1,
                'targetable_type' => yacht::class,
                'targetable_id' => 1,
            ],
        ];

        foreach ($checklists as $list) {
            ChecklistItem::create($list);
        }

    }
}

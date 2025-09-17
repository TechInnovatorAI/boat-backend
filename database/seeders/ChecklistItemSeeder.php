<?php

namespace Database\Seeders;


use App\Models\ChecklistItem;
use App\Models\Yacht;
use Illuminate\Database\Seeder;

class ChecklistItemSeeder extends Seeder
{
    public function run(): void
    {

        $checklists = [
            [
                'id' => 1,
                'code' => 'XXXX',
                'label' => 'XXXX label',
                'description' => '>>>',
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

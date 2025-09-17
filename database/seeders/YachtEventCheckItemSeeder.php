<?php

namespace Database\Seeders;

use App\Models\YachtEvent;
use App\Models\YachtEventCheckItem;
use App\Models\YachtSystemNode;
use Illuminate\Database\Seeder;

class YachtEventCheckItemSeeder extends Seeder
{
    public function run(): void
    {

        $items = [
            [
                'id'                => 1,
                'event_id'          => 1, // yacht_event_id
                'label'             => 'Do dis', // ??
                'required'          => 1, // ??
                'result_status_id'  => 1, // 'Assessment'
                'comment'           => 'Doing dis',
                'sort_order'        => 0,
            ],
            [
                'id'                => 2,
                'event_id'          => 1, // yacht_event_id
                'label'             => 'Do dat', // ??
                'required'          => 1, // ??
                'result_status_id'  => 1, // 'Assessment'
                'comment'           => 'Doing dat',
                'sort_order'        => 0,
            ],

        ];

        foreach ($items as $item) {
            YachtEventCheckItem::create($item);
        }
    }
}

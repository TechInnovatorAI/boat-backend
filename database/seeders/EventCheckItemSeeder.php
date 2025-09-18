<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventCheckItem;
use App\Models\YachtSystemNode;
use Illuminate\Database\Seeder;

class EventCheckItemSeeder extends Seeder
{
    public function run(): void
    {

        $items = [
            [
                'id'                => 1,
                'event_id'          => 1, // yacht_event_id
                'label'             => 'Do dis 2', // ??
                'required'          => 1, // ??
                'result_status_id'  => 1, // 'Assessment'
                'comment'           => 'Doing dis second',
                'sort_order'        => 2,
            ],
            [
                'id'                => 2,
                'event_id'          => 1, // yacht_event_id
                'label'             => 'Do dat 3', // ??
                'required'          => 1, // ??
                'result_status_id'  => 1, // 'Assessment'
                'comment'           => 'Doing dis third',
                'sort_order'        => 3,
            ],
            [
                'id'                => 3,
                'event_id'          => 1, // yacht_event_id
                'label'             => 'Do dat 1', // ??
                'required'          => 1, // ??
                'result_status_id'  => 1, // 'Assessment'
                'comment'           => 'Doing dis second',
                'sort_order'        => 1,
            ],
        ];

        foreach ($items as $item) {
            EventCheckItem::create($item);
        }
    }
}

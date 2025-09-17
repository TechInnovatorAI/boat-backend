<?php

namespace Database\Seeders;

use App\Models\YachtEvent;
use App\Models\YachtSystemNode;
use Illuminate\Database\Seeder;

class YachtEventSeeder extends Seeder
{
    public function run(): void
    {

        $kinds = [
            [
                'id'             => '1',
                'eventable_type' => YachtSystemNode::class,
                'eventable_id'   => 1, // Llanreath
                'event_kind_id'  => 1, // Maintenance Event
                'title'          => 'Dummy Title',
                'status_id'      => '1', // Assessment
                //'checklist_template_id' => '1' // Dummy Checklist
            ],
        ];

        foreach ($kinds as $kind) {
            YachtEvent::create($kind);
        }
    }
}

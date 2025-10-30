<?php

namespace Database\Seeders;

use App\Models\ReqItem;
use App\Models\ReqGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReqGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $reqGroups = [
            [
                'id' => 1,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Regulations',
                'description' => 'National or international regulations',
                'can_select' => 0,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            /* L2 reg groups
            [
                'id' => 2,
                'parent_id' => 1,
                'type' => 'Requirement',
                'name' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
                'description' => 'Swiss Yacht Regulations',
                'can_select' => 1,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'parent_id' => 1,
                'type' => 'Requirement',
                'name' => 'Guidelines for the equipment of Swiss seagoing yachts',
                'description' => 'Guidelines for the equipment of Swiss seagoing yachts',
                'can_select' => 1,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'parent_id' => 1,
                'type' => 'Requirement',
                'name' => 'The Workboat Code',
                'description' => 'The Workboat Code',
                'can_select' => 1,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            */
            [
                'id' => 2,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Standards',
                'description' => 'National or international standards',
                'can_select' => 0,
                'sort_order' => 2,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Performance',
                'description' => 'Yacht performance criteria such as speed, fuel consumption and others',
                'can_select' => 0,
                'sort_order' => 3,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Design - Seaworthiness',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'can_select' => 0,
                'sort_order' => 4,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 5,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Yacht Particulars',
                'description' => 'Particulars of yacht',
                'can_select' => 0,
                'sort_order' => 5,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 6,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Signals - Radios',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'can_select' => 0,
                'sort_order' => 6,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 7,
                'parent_id' => null,
                'type' => 'Requirement',
                'name' => 'Maintenance requirements',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'can_select' => 0,
                'sort_order' => 8,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

            /* Remove specs>now in spc group
            [
                'id' => 11,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Yacht Systems',
                'description' => 'Technical systems essential for operation, propulsion, control, safety and support functions of the yacht.',
                'can_select' => 0,
                'sort_order' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 12,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Certificates',
                'description' => 'National Flat, Insurance and other certificates.',
                'can_select' => 0,
                'sort_order' => 2,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 13,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Manuals',
                'description' => 'Manuals for equipment on board',
                'can_select' => 0,
                'sort_order' => 3,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 14,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Checklists',
                'description' => 'Checklists.',
                'can_select' => 0,
                'sort_order' => 4,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 15,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Forms',
                'can_select' => 0,
                'description' => 'Forms.',
                'sort_order' => 5,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 16,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Drawings',
                'description' => 'Yacht drawings.',
                'can_select' => 0,
                'sort_order' => 6,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 17,
                'parent_id' => null,
                'type' => 'Specification',
                'name' => 'Signage',
                'description' => 'Signage on board.',
                'can_select' => 0,
                'sort_order' => 4,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            */
        ];

        foreach ($reqGroups as $key => $reqGroup) {
            ReqGroup::create($reqGroup);
        }
    }
}

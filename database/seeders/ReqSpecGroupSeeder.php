<?php

namespace Database\Seeders;

use App\Models\ReqSpecItem;
use App\Models\ReqSpecGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReqSpecGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $reqSpecGroups = [
            [
                'id' => 1,
                'type' => 'Requirement',
                'name' => 'Regulations',
                'description' => 'National or international regulations',
                // 'model_type' => 'App\Models\ReqSpecItem',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'type' => 'Requirement',
                'name' => 'Standards',
                'description' => 'National or international standards',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'type' => 'Requirement',
                'name' => 'Performance',
                'description' => 'Yacht performance criteria such as speed, fuel consumption and others',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'type' => 'Requirement',
                'name' => 'Design - Seaworthiness',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 5,
                'type' => 'Requirement',
                'name' => 'Yacht Particulars',
                'description' => 'Design requirements that related to different types of signals and communication requirements such as visual signals, radio signals, lights, sound, etc..',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 6,
                'type' => 'Requirement',
                'name' => 'Signals - Radios',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 7,
                'type' => 'Requirement',
                'name' => 'Maintenance requirements',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

            [
                'id' => 8,
                'type' => 'Specification',
                'name' => 'Yacht Systems',
                'description' => 'Technical systems essential for operation, propulsion, control, safety and support functions of the yacht.',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 9,
                'type' => 'Specification',
                'name' => 'Certificates',
                'description' => 'National Flat, Insurance and other certificates.',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 10,
                'name' => 'Manuals',
                'type' => 'Specification',
                'description' => 'Manuals for equipment on board',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 11,
                'name' => 'Checklists',
                'description' => 'Checklists.',
                'type' => 'Specification',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 12,
                'name' => 'Forms',
                'description' => 'Forms.',
                'type' => 'Specification',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 13,
                'name' => 'Drawings',
                'description' => 'Yacht drawings.',
                'type' => 'Specification',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 14,
                'name' => 'Signage',
                'description' => 'Signage on board.',
                'type' => 'Specification',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($reqSpecGroups as $key => $reqSpecGroup) {
            ReqSpecGroup::create($reqSpecGroup);
        }
    }
}

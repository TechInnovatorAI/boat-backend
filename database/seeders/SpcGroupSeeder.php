<?php

namespace Database\Seeders;

use App\Models\SpcGroup;
use Illuminate\Database\Seeder;

class SpcGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $spcGroups = [
            // L1 > Propulsion
            [
                'id' => 1,
                'parent_id' => null,
                'name' => 'Propulsion Systems',
                'description' => 'Yacht propulsion systems',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            // L2 > Propulsion
            [
                'id' => 2,
                'parent_id' => 1, // Propulsion
                'name' => 'Engines',
                'description' => 'Ship Engines',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            [
                'id' => 3,
                'parent_id' => 1, // Propulsion
                'name' => 'Gear box',
                'description' => 'Guidelines for the equipment of Swiss seagoing yachts',
                'can_select' => 0,
                'sort_order' => 2,
            ],
            [
                'id' => 4,
                'parent_id' => 1, // Propulsion
                'name' => 'Stern Gear',
                'description' => 'Drive shaft and propeller(s) and stuff',
                'can_select' => 1,
                'sort_order' => 3,
            ],
            [
                'id' => 5,
                'parent_id' => 1, // Propulsion
                'name' => 'Exhaust Systems',
                'description' => 'Mufflers, exhausts and chimneys.',
                'can_select' => 0,
                'sort_order' => 4,
            ],
            [
                'id' => 6,
                'parent_id' => 1, // Propulsion
                'name' => 'Steering Systems',
                'description' => 'Rudder, steering wheel and stuff',
                'can_select' => 0,
                'sort_order' => 3,
            ],
            // L1 > Hull & Superstructure
            [
                'id' => 7,
                'parent_id' => null,
                'name' => 'Hull & Superstructure',
                'description' => 'Hull & Superstructure.',
                'can_select' => 0,
                'sort_order' => 8,
            ],
            // L2 > Hull & Superstructure
            [
                'id' => 8,
                'parent_id' => 7, // Hull
                'name' => 'Markings & Identification',
                'description' => 'Hull Markings and other forms of identification.',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            [
                'id' => 9,
                'parent_id' => 7, // Hull
                'name' => 'Superstructure',
                'description' => 'Superstructure above deck.',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            [
                'id' => 10,
                'parent_id' => 7, // Hull
                'name' => 'Deck',
                'description' => 'Deck + deck fittings.',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            [
                'id' => 11,
                'parent_id' => 7, // Hull
                'name' => 'Hull',
                'description' => 'Hull and keel.',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            // L1 > Documents
            [
                'id' => 12,
                'parent_id' => null,
                'name' => 'Documents',
                'description' => 'Documents of all types such as Flag Certificates, Insurance, Purchase agreements .',
                'can_select' => 0,
                'sort_order' => 2,
            ],
            // L2 > Documents
            [
                'id' => 13,
                'parent_id' => 12, // Documents
                'name' => 'Certificates',
                'description' => 'Certificates of all types. Registration, insurance etc...',
                'can_select' => 0,
                'sort_order' => 1,
            ],
            [
                'id' => 14,
                'parent_id' => 12, // Documents
                'name' => 'Signage',
                'description' => 'Signage on board.',
                'can_select' => 0,
                'sort_order' => 4,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            // L1 > Electronics
            [
                'id' => 15,
                'parent_id' => null,
                'name' => 'Electronics',
                'description' => 'Ship navigation & signal electronics',
                'can_select' => 0,
                'sort_order' => 3,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            // L2 > Electronics
            [
                'id' => 16,
                'parent_id' => 15, // Electronics
                'name' => 'Navigation',
                'description' => 'Navigation electronics. Radar, AIS, etc...',
                'can_select' => 0,
                'sort_order' => 4,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 17,
                'parent_id' => 15, // Electronics
                'name' => 'Radios + VHF',
                'description' => 'Radios + VHF.',
                'can_select' => 0,
                'sort_order' => 5,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            // L1 > Drawings
            [
                'id' => 18,
                'parent_id' => null,
                'name' => 'Drawings',
                'description' => 'Yacht drawings.',
                'can_select' => 0,
                'sort_order' => 6,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            // L1 > SOLAS
            [
                'id' => 19,
                'parent_id' => null,
                'name' => 'SOLAS',
                'description' => 'Equipment for safety of life at sea.',
                'can_select' => 0,
                'sort_order' => 6,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            // L2 > SOLAS
            [
                'id' => 20,
                'parent_id' => 19,
                'name' => 'Liferaft',
                'description' => 'Liferafts.',
                'can_select' => 0,
                'sort_order' => 6,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

        ];

        foreach ($spcGroups as $key => $spcGroup) {
            SpcGroup::create($spcGroup);
        }
    }
}

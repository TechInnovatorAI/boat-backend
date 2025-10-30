<?php

namespace Database\Seeders;


use App\Models\SpcNodeType;
use App\Models\Team;
use App\Models\CatalogType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Role;

class SpcNodeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpcNodeType::query()->delete();

        $spcNodeTypes = [
            // Specification > SOLAS
            [
                'id' => 1,
                'spc_group_id' => 20, // Liferafts
                'name' => 'Liferaft',
                'description' => 'Liferafts',
            ],
            // SpcGroup > Propulsion(1)/Engines(2)
            [
                'id' => 2,
                'spc_group_id' => 2, // Propulsion/Engines
                'name' => 'Engine',
                'description' => 'The motor of the yacht.',
            ],
            [
                'id' => 3,
                'spc_group_id' => 2, // Propulsion/Engines
                'name' => 'Engine Controls',
                'description' => 'Engine Controls.',
            ],
            [
                'id' => 4,
                'name' => 'Air Induction',
                'spc_group_id' => 2, // Propulsion/Engines
                'description' => 'Engine Controls.',
            ],
            // SpcGroup > Propulsion(1)/Steering (6)
            [
                'id' => 5,
                'name' => 'Rudder',
                'spc_group_id' => 6, // Propulsion/Steering
                'description' => 'Rudder.',
            ],
            [
                'id' => 6,
                'name' => 'Steering Lines',
                'spc_group_id' => 6, // Propulsion/Steering
                'description' => 'Hydraulic, mechanical or cable steering lines. Connection from helm to rudder.',
            ],
            [
                'id' => 7,
                'name' => 'Steering Controls',
                'spc_group_id' => 6, // Propulsion/Steering
                'description' => 'Wheel, joystick, tiller or other steering controls.',
            ],
            // SpcGroup > Electronics & Navigation (16) > Navigation (XX)
            [
                'id' => 8,
                'spc_group_id' => 16, // Electronics(16)/Navigation
                'name' => 'AIS',
                'description' => 'Automatic Identification System.',
            ],
            // SpcGroup > Documents(15) > Certificates (XX)
            [
                'id' => 9,
                'spc_group_id' => 13, //
                'name' => 'Yacht Registration Certificate',
                'description' => 'Yacht registration certificate.',
            ],
            // SpcGroup > Documents(15) > Certificates (XX)
            [
                'id' => 10,
                'spc_group_id' => 8, // Markings & identification
                'name' => 'Hull Markings',
                'description' => 'Hull Markings.',
            ],

        ];

        foreach ($spcNodeTypes as $key => $spcNodeType) {
            SpcNodeType::create($spcNodeType);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\RequirementSource;
use App\Models\RequirementCategory;
use App\Models\SpecificationCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecificationCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $specificationCategories = [
            [
                'id' => 1,
                'name' => 'Yacht Systems',
                'description' => 'Technical systems essential for operation, propulsion, control, safety and support functions of the yacht.',
                // 'model_type' => 'App\Models\DesignSeaworthiness',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'name' => 'Certificates',
                'description' => 'National Flat, Insurance and other certificates.',
                // 'model_type' => 'App\Models\RequirementSource',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'name' => 'Manuals',
                // 'model_type' => 'App\Models\Standard',
                'description' => 'Manuals for equipment on board',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'name' => 'Checklists',
                'description' => 'Checklists.',
                //   'model_type' => 'App\Models\Performance',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 5,
                'name' => 'Forms',
                'description' => 'Forms.',
                //   'model_type' => 'App\Models\Performance',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 6,
                'name' => 'Drawings',
                'description' => 'Yacht drawings.',
                //    'model_type' => 'App\Models\DesignSeaworthiness',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 7,
                'name' => 'Signage',
                'description' => 'Signage on board.',
                //  'model_type' => 'App\Models\DesignSeaworthiness',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

        ];

        foreach ($specificationCategories as $key => $specificationCategory) {
            SpecificationCategory::create($specificationCategory);
        }
    }
}

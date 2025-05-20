<?php

namespace Database\Seeders;

use App\Models\Regulation;
use App\Models\RequirementCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RequirementCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $requirementCategories = [
            [
                'id' => 1,
                'name' => 'Regulation',
                'description' => 'National or international regulations',
                'model_type' => 'App\Models\Regulation',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'name' => 'Standards',
                'model_type' => 'App\Models\Standard',
                'description' => 'National or international standards',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'name' => 'Performance',
                'description' => 'Yacht performance criteria such as speed, fuel consumption and others',
                'model_type' => 'App\Models\Performance',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'name' => 'Design - Seaworthiness',
                'description' => 'Design requirements that contribute to seaowrthiness.',
                'model_type' => 'App\Models\DesignSeaworthiness',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($requirementCategories as $key => $requirementCategory) {
            RequirementCategory::create($requirementCategory);
        }
    }
}

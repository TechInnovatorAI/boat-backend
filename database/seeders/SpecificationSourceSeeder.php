<?php

namespace Database\Seeders;

use App\Models\RequirementSource;
use App\Models\SpecificationSource;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecificationSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {

        $specificationSources = [
            [
                'id' => 1,
                'specification_category_id' => 1, // Systems
                'reference' => 'Not used',
                'name' => 'Propulsion Systems',
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 4,
                'version' => 'No used',
                'issue_date' => '2025-01-25 17:35:23',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'specification_category_id' => 1, // Systems
                'reference' => '',
                'name' => 'Hull & Superstructure',
                'language_id' => 1,
                'country_id' => 235,
                'catalog_company_id' => 5,
                'version' => 'not used',
                'issue_date' => '2025-01-22',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
            ],
            [
                'id' => 3,
                'specification_category_id' => 1, // Systems
                'reference' => '',
                'name' => 'Steering Systems',
                'language_id' => 1,
                'country_id' => null,
                'catalog_company_id' => null,
                'version' => '1',
                'issue_date' => '2025-06-09',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
            ],
            [
                'id' => 4,
                'specification_category_id' => 1, // Systems
                'reference' => '',
                'name' => 'Electronics and Navigation Systems',
                'language_id' => 1,
                'country_id' => null,
                'catalog_company_id' => null,
                'version' => '1',
                'issue_date' => '2025-06-09',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
            ],
        ];

        foreach ($specificationSources as $specificationSource) {
            SpecificationSource::create($specificationSource);

        }
    }
}

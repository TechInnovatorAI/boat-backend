<?php

namespace Database\Seeders;

use App\Models\RequirementSource;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RequirementSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {

        $requirementSources = [
            [
                'id' => 1,
                'requirement_category_id' => 1,
                'reference' => '747.321.7',
                'title' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 4,
                'version' => 'vom 15. März 1971 (Stand am 1. Januar 2025)',
                'issue_date' => '2025-01-25 17:35:23',
                'deprecate_date' => '',
                'current' => 1,
                'url' => 'www.google.com',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'requirement_category_id' => 1,
                'reference' => '',
                'title' => 'The Workboat Code',
                'language_id' => 1,
                'country_id' => 235,
                'catalog_company_id' => 5,
                'version' => 'Edition 3',
                'issue_date' => '2025-01-22',
                'deprecate_date' => '',
                'current' => 1,
                'url' => 'https://assets.publishing.service.gov.uk/media/6790d79bb1e4f5cbd3a34db5/Workboat_Code_Edition_3.pdf',
            ],
            // maintenance requirements
            [
                'id' => 3,
                'requirement_category_id' => 7, // maintenance requirements
                'reference' => '',
                'title' => 'Gardner 8lXb Maintenance ',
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

        foreach ($requirementSources as $requirementSource) {
            RequirementSource::create($requirementSource);

        }
    }
}

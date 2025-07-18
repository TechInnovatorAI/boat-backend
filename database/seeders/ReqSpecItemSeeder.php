<?php

namespace Database\Seeders;

use App\Models\ReqSpecItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqSpecItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {

        $reqSpecItems = [
            [
                'id' => 1,
                'req_spec_group_id' => 2,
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
                'req_spec_group_id' => 3, // Regulations
                'language_id' => 1,
                'country_id' => 216, // Switzerland
                'catalog_company_id' => 4,
                'reference' => '',
                'title' => 'Guidelines for the equipment of Swiss seagoing yachts',
                'version' => '1',
                'issue_date' => '2025-02-01',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
            ],
            [
                'id' => 3,
                'req_spec_group_id' => 4,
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
                'id' => 4,
                'req_spec_group_id' => 7, // maintenance requirements
                'language_id' => 1,
                'country_id' => null,
                'catalog_company_id' => null,
                'reference' => '',
                'title' => 'Gardner 8lXb Maintenance ',
                'version' => '1',
                'issue_date' => '2025-06-09',
                'deprecate_date' => '',
                'current' => 1,
                'url' => '',
            ],

        ];

        foreach ($reqSpecItems as $reqSpecItem) {
            ReqSpecItem::create($reqSpecItem);

        }
    }
}

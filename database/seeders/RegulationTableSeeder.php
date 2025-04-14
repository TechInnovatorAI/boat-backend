<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegulationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $swissYachtRegulator = DB::table('companies')->where('name', 'Swiss Maritime Navigation Office (SMNO)')->first();

        $ukMcaRegulator = DB::table('companies')->where('name', 'Maritime and Coast Guard Agency')->first();

        $requirementCategoryRegulation = DB::table('requirement_categories')->where('name', 'Regulation')->first();
        $regulations = [
            [
                'requirement_category_id' => $requirementCategoryRegulation->id,
                'reference' => '747.321.7',
                'title' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
                'language_id' => 1,
                'country_id' => 216,
                'company_id' => $swissYachtRegulator->id,
                'version' => 'vom 15. März 1971 (Stand am 1. Januar 2025)',
                'issue_date' => '2025-01-25 17:35:23',
                'deprecate_date' => '',
                'current' => 1,
                'url' => 'www.google.com',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'requirement_category_id' => $requirementCategoryRegulation->id,
                'reference' => '',
                'title' => 'The Workboat Code',
                'language_id' => 1,
                'country_id' => 235,
                'company_id' => $ukMcaRegulator->id,
                'version' => 'Edition 3',
                'issue_date' => '2025-01-22',
                'deprecate_date' => '',
                'current' => 1,
                'url' => 'https://assets.publishing.service.gov.uk/media/6790d79bb1e4f5cbd3a34db5/Workboat_Code_Edition_3.pdf',
            ],

        ];

        foreach ($regulations as $regulation) {
            Regulation::create($regulation);

        }
    }
}

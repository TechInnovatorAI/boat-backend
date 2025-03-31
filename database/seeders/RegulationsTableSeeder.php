<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegulationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {

        $regulations = [
            [
                'id' => 1,
                'reference' => '747.321.7',
                'title' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
                'regulator_id' => '3',
                'language_id' => 1,
                'country_id' => 216,
                'company_id' => 3,
                'version' => 'vom 15. März 1971 (Stand am 1. Januar 2025)',
                'issue_date' => '2025-01-25 17:35:23',
                'deprecate_date' => '',
                'current' => 1,
                'url' => 'www.google.com',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($regulations as $regulation) {
            Regulation::create($regulation);

        }
    }
}

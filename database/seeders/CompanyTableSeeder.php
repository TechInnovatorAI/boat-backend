<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Company::truncate();

        $companies = [
            [
                'ID' => '1',
                'name' => 'Roche Diagnostics',
                'description' => '',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'website' => 'www.roche.com',
                'address' => 'Roche',
                //  'created_by' => '',
                //   'approval_status' => '',
                //  'approved_by' => '',
                //  'created_at' => '2018-03-28 18:30:00',
                //  'updated_at' => '2018-03-28 18:30:00',
            ],
            [
                'ID' => '2',
                'name' => 'Siemens',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'description' => '',
                'website' => 'www.siemens-healthineers.com',
                'address' => 'Germany'
            ],
            [
                'ID' => '3',
                'name' => 'Swiss Maritime Navigation Office (SMNO)',
                'description' => 'The Swiss Maritime Navigation Office (SMNO) is the Swiss centre of competence for maritime navigation and questions relating to the Law of the Sea. It represents Switzerland in international organisations and also implements national and international maritime legislation and the Antarctic Treaty. In addition to supervising all seagoing vessels under the Swiss flag, it is also the registration authority for yachts and coastal vessels.',
                'sector' => 'Government',
                'type' => 'Regulator',
                'website' => 'https://www.schweizerischesseeschifffahrtsamt.eda.admin.ch/en',
                'address' => 'Elisabethenstrasse 33, P.O.Box, 4010 Basel',
                // 'created_by' => '',
                //  'approval_status' => '',
                //  'approved_by' => '',
                //   'created_at' => '',
                //   'updated_at' => '',
            ],
        ];

        foreach ($companies as $key => $value) {
            Company::create($value);
        }
    }
}

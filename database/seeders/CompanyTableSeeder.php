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
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Company::truncate();

        $companies = [
            [
                'name' => 'Roche Diagnostics',
                'description' => '',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'website' => 'www.roche.com',
                'address' => 'Roche',
            ],
            [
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
            ],
            [
                'name' => 'Maritime and Coast Guard Agency',
                'description' => 'We work to prevent the loss of life on the coast and at sea. We produce legislation and guidance on maritime matters, and provide certification to seafarers. MCA is an executive agency, sponsored by the Department for Transport.',
                'sector' => 'Government',
                'type' => 'Regulator',
                'website' => 'http://www.gov.uk/government/organisations/maritime-and-coastguard-agency',
                'address' => 'Bay 2/23, Spring Place, 105 Commercial Road, Southampton, SO15 1EG ',
            ],
        ];

        foreach ($companies as $key => $value) {
            Company::create($value);
        }

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

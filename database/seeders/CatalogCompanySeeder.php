<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CatalogCompany;

class CatalogCompanySeeder extends Seeder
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

        CatalogCompany::truncate();

        $companies = [
            [
                'id' => '1',
                'name' => 'Dummy',
                'description' => 'Dummy company to be used for users cusotom makes and models',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'website' => 'www.dummy.com',
                'address' => 'Dummy',
            ],

            [
                'id' => '2',
                'name' => 'Roche Diagnostics',
                'description' => '',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'website' => 'www.roche.com',
                'address' => 'Roche',
            ],
            [
                'id' => '3',
                'name' => 'Siemens',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'description' => '',
                'website' => 'www.siemens-healthineers.com',
                'address' => 'Germany'
            ],
            [
                'id' => '4',
                'name' => 'Swiss Maritime Navigation Office (SMNO)',
                'description' => 'The Swiss Maritime Navigation Office (SMNO) is the Swiss centre of competence for maritime navigation and questions relating to the Law of the Sea. It represents Switzerland in international organisations and also implements national and international maritime legislation and the Antarctic Treaty. In addition to supervising all seagoing vessels under the Swiss flag, it is also the registration authority for yachts and coastal vessels.',
                'sector' => 'Government',
                'type' => 'Regulator',
                'website' => 'https://www.schweizerischesseeschifffahrtsamt.eda.admin.ch/en',
                'address' => 'Elisabethenstrasse 33, P.O.Box, 4010 Basel',
            ],
            [
                'id' => '5',
                'name' => 'Maritime and Coast Guard Agency',
                'description' => 'We work to prevent the loss of life on the coast and at sea. We produce legislation and guidance on maritime matters, and provide certification to seafarers. MCA is an executive agency, sponsored by the Department for Transport.',
                'sector' => 'Government',
                'type' => 'Regulator',
                'website' => 'http://www.gov.uk/government/organisations/maritime-and-coastguard-agency',
                'address' => 'Bay 2/23, Spring Place, 105 Commercial Road, Southampton, SO15 1EG ',
            ],
            [
                'id' => '6',
                'name' => 'Bering Yachts, LLC',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'description' => 'Bering Yachts specializes in crafting ocean-worthy steel yachts.',
                'website' => 'https://beringyachts.com/',
                'address' => ' 12608 Leatherwood Court, Raleigh, NC 27613, USA'
            ],
            [
                'id' => '7',
                'name' => 'Gardner Marine Diesels Ltd',
                'sector' => 'Private',
                'type' => 'Manufacturer',
                'description' => 'Bering Yachts specializes in crafting ocean-worthy steel yachts.',
                'website' => 'https://beringyachts.com/',
                'address' => '4J-4K Sparrow Way, Lakesview Int’l Business Park, Hersden, Canterbury, Kent CT3 4JH, England, UK'
            ],
            [
                'id' => '8',
                'name' => 'Will Ayres Shipwright',
                'sector' => 'Private',
                'type' => 'Supplier',
                'description' => 'Fine Carpentry & Yacht Refurbishing.',
                'website' => '',
                'address' => '+4407842709642'
            ],
            [
                'id' => '9',
                'name' => 'Elliot Acastra',
                'sector' => 'Private',
                'type' => 'Supplier',
                'description' => 'Yacht Carpentry.',
                'website' => null,
                'address' => '+4401405766181'
            ],

        ];

        foreach ($companies as $key => $value) {
            CatalogCompany::create($value);
        }

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

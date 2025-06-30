<?php

namespace Database\Seeders;

use App\Models\SpecificationCategory;
use App\Models\SpecificationDomain;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecificationDomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $specificationDomains = [
            [
                'id' => 1,
                'specification_source_id' => 1,
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 1,
                'reference' => 'REF-001',
                'name' => 'Engine(s)',
                'version' => '1.0',
                'issue_date' => '2024-01-15',
                'deprecate_date' => null,
                'current' => true,
                'url' => 'https://example.com/specifications/alpha',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'specification_source_id' => 1,
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 1,
                'reference' => 'REF-002',
                'name' => 'Gear Box',
                'version' => '2.1',
                'issue_date' => '2023-11-05',
                'deprecate_date' => null,
                'current' => true,
                'url' => 'https://example.com/specifications/beta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'specification_source_id' => 1,
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 1,
                'reference' => 'REF-003',
                'name' => 'Stern Gear',
                'version' => '0.9-beta',
                'issue_date' => '2022-09-10',
                'deprecate_date' => '2024-12-31',
                'current' => false,
                'url' => 'https://example.com/specifications/gamma',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'specification_source_id' => 1,
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 4,
                'reference' => 'REF-004',
                'name' => 'Exhaust System(s)',
                'version' => '3.0',
                'issue_date' => '2021-06-30',
                'deprecate_date' => null,
                'current' => true,
                'url' => 'https://example.com/specifications/delta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'specification_source_id' => 2, // Hull & Superstructure
                'language_id' => 1,
                'country_id' => 216,
                'catalog_company_id' => 4,
                'reference' => 'REF-004',
                'name' => 'Markings & Identification',
                'version' => '3.0',
                'issue_date' => '2021-06-30',
                'deprecate_date' => null,
                'current' => true,
                'url' => 'https://example.com/specifications/delta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($specificationDomains as $key => $specificationDomain) {
            SpecificationDomain::create($specificationDomain);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\CatalogEventKind;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CatalogCompany;

class CatalogEventKindSeeder extends Seeder
{
    public function run(): void
    {

        $kinds = [
            [
                'id' => '1',
                'code' => 'MAINTENANCE',
                'name' => 'Maintenance',
                'description' => 'Maintain a system to operational readiness',
                'sort_order' => '0',
            ],
            [
                'id' => '2',
                'code' => 'INSPECT',
                'name' => 'Inspection',
                'description' => 'Inspect the status of a node.',
                'sort_order' => '1',
            ],
            [
                'id' => '3',
                'code' => 'TEST',
                'name' => 'Test',
                'description' => 'Test the status of a node.',
                'sort_order' => '1',
            ],

        ];

        foreach ($kinds as $kind) {
            CatalogEventKind::create($kind);
        }

    }
}

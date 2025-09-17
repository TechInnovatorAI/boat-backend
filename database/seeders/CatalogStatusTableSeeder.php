<?php

namespace Database\Seeders;

use App\Models\CatalogStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'id' => 1,
                'code' => 'code1',
                'name' => 'Assessment',
                'description' => 'Undergoing assessment to determin if an in-scope requirement.',
                'category' => null,
                'is_default' => true,
                'is_terminal' => false,
                'sort_order' => 0,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'code' => 'code2',
                'name' => 'in-scope',
                'description' => 'In scope, not yet satisfied.',
                'category' => null,
                'is_default' => false,
                'is_terminal' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($statuses as $status) {
            CatalogStatus::create($status);
        }
    }
}

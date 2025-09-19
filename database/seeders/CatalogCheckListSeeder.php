<?php

namespace Database\Seeders;

use App\Models\CatalogChecklist;
use Illuminate\Database\Seeder;

class CatalogCheckListSeeder extends Seeder
{
    public function run(): void
    {

        $templates = [
            [
                'id' => 1,
                'name' => 'Dummy Checklist',
                'description' => 'Dummy Checklist',
                'is_active' => 1, // Test Action
            ],
        ];

        foreach ($templates as $template) {
            CatalogChecklist::create($template);
        }

    }
}

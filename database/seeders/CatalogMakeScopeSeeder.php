<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\CatalogMakeScope;
use App\Models\SpcNodeType;
use App\Models\Clause;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogMakeScopeSeeder extends Seeder
{
    public function run(): void
    {
        CatalogMakeScope::query()->delete();

        $makes = [
            [
                'id' => 1,
                'catalog_make_id' => 1, // Bering
                'scope_type' => 'yacht',
                'scope_id' => null,
            ],
            [
                'id' => 2,
                'catalog_make_id' => 2, // Gardner
                'scope_type' => 'SpcNodeType',
                'scope_id' => 2,
            ],
            [
                'id' => 3,
                'catalog_make_id' => 3, // Custom
                'scope_type' => 'yacht',
                'scope_id' => null,
            ],
        ];

        foreach ($makes as $key => $make) {
            CatalogMakeScope::create($make);

        }
    }
}

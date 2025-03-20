<?php

namespace Database\Seeders;

use App\Models\RegulationStructure;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegulationStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegulationStructure::factory()->count(50)->create();
    }
}

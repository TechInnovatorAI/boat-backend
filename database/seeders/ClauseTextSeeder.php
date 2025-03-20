<?php

namespace Database\Seeders;

use App\Models\ClausesText;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClauseTextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ClausesText::factory()->count(50)->create();
    }
}

<?php

namespace Database\Seeders;

use App\Models\Clause;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClauseTableSeeder extends Seeder
{
    public function run(): void
    {
        Clause::factory()->count(50)->create();
    }
}

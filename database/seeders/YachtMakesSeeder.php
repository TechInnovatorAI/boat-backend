<?php

namespace Database\Seeders;

use App\Models\YachtMake;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YachtMakesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $yachtModels = [
            [
                'id' => 1,
                'company_id' => 5,
                'make' => 'Bering',
            ],
        ];

        foreach ($yachtModels as $key => $yachtModel) {
            YachtMake::create($yachtModel);
        }
    }
}

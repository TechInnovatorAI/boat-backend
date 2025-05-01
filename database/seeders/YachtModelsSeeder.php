<?php

namespace Database\Seeders;

use App\Models\YachtModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;

class YachtModelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $yachtModels = [
            [
                'id' => '1',
                'company_id' => '5', // Bering
                'make_id' => 1,
                'model' => '65',
            ],
            [
                'id' => '2',
                'company_id' => '5', // Bering
                'make_id' => 1,
                'model' => '72',
            ],
        ];

        foreach ($yachtModels as $key => $yachtModel) {
            YachtModel::create($yachtModel);
        }
    }
}

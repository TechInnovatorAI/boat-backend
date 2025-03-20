<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\AppConfigurationTableSeeder;
use Database\Seeders\ConsentTextTableSeeder;
use Database\Seeders\CountryTableSeeder;
use Database\Seeders\LanguageTableSeeder;
use Database\Seeders\UnitTableSeeder;
use Database\Seeders\MasterProductTableSeeder;
use Database\Seeders\UserTableSeeder;
use Database\Seeders\ResultTableSeeder;
use Database\Seeders\ResultImageTableSeeder;
use Database\Seeders\ImageTableSeeder;
use Database\Seeders\ResultMasterAssayTableSeeder1;
use Database\Seeders\ResultMasterAssayTableSeeder2;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AppConfigurationTableSeeder::class,
            AppConfigurationTableSeeder::class,
            ConsentTextTableSeeder::class,
            CountryTableSeeder::class,
            LanguageTableSeeder::class,
            RegulationsTableSeeder::class, // has foreign key dependency on Language
            RegulationStructureSeeder::class,
            ClauseTableSeeder::class, // has foreign key dependency on Regulations
            ClauseTextSeeder::class, // has foreign key dependency on Language & Clause
            UnitTableSeeder::class,
            MasterProductTableSeeder::class,
            UserTableSeeder::class,
            TeamsTableSeeder::class,
            RolesTableSeeder::class
        ]);
//		$this->call(ResultTableSeeder::class);
//		$this->call(ResultImageTableSeeder::class);
//		$this->call(ImageTableSeeder::class);
//		$this->call(ResultMasterAssayTableSeeder1::class);
//		$this->call(ResultMasterAssayTableSeeder2::class);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}

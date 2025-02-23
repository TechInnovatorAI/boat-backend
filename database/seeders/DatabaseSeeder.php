<?php

namespace Database\Seeders;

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

class DatabaseSeeder extends Seeder {
	/**
	 * Seed the application's database.
	 *
	 * @return void
	 */
	public function run() {
		$this->call(AppConfigurationTableSeeder::class);
        $this->call(AppConfigurationTableSeeder::class);
        $this->call(AdminsTableSeeder::class);
        $this->call(ConsentTextTableSeeder::class);
		$this->call(CountryTableSeeder::class);
		$this->call(LanguageTableSeeder::class);
		$this->call(UnitTableSeeder::class);
		$this->call(MasterProductTableSeeder::class);
		$this->call(UserTableSeeder::class);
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

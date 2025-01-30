<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Region::truncate();

		$countries = [
			['name' => 'Africa', 'code' => '002' ],
			['name' => 'Americas', 'code' => '019' ],
			['name' => 'Asia', 'code' => '142' ],
			['name' => 'Europe', 'code' => '150' ],
			['name' => 'Oceania', 'code' => '009' ],
		];

		foreach ($countries as $key => $value) {
			Region::create($value);
		}
	}
}

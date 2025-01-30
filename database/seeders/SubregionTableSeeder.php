<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subregion;

class SubregionTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Subregion::truncate();

		$countries = [
			['name' => 'Northern Africa', 'code' => '015', 'region' => 1 ],
			['name' => 'Sub-Saharan Africa', 'code' => '202', 'region' => 1 ],

			['name' => 'Northern America', 'code' => '021', 'region' => 2 ],
			['name' => 'Latin America and the Caribbean', 'code' => '419', 'region' => 2 ],

			['name' => 'Central Asia', 'code' => '143', 'region' => 3 ],
			['name' => 'Western Asia', 'code' => '145', 'region' => 3 ],
			['name' => 'Eastern Asia', 'code' => '030', 'region' => 3 ],
			['name' => 'Southern Asia', 'code' => '034', 'region' => 3 ],
			['name' => 'South-eastern Asia', 'code' => '035', 'region' => 3 ],

			['name' => 'Northern Europe', 'code' => '154', 'region' => 4 ],
			['name' => 'Western Europe', 'code' => '155', 'region' => 4 ],
			['name' => 'Eastern Europe', 'code' => '151', 'region' => 4 ],
			['name' => 'Southern Europe', 'code' => '039', 'region' => 4 ],

			['name' => 'Australia and New Zealand', 'code' => '053', 'region' => 5 ],
			['name' => 'Melanesia', 'code' => '054', 'region' => 5 ],
			['name' => 'Micronesia', 'code' => '057', 'region' => 5 ],
			['name' => 'Polynesia', 'code' => '061', 'region' => 5 ],
		];

		foreach ($countries as $key => $value) {
			Subregion::create($value);
		}
	}
}

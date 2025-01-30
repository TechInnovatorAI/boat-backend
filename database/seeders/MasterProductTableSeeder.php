<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterProduct;

class MasterProductTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		MasterProduct::truncate();

		$masterProducts = [
			['current_version_id' => '1'],
			['current_version_id' => '2'],
			['current_version_id' => '3'],
			['current_version_id' => '4'],
			['current_version_id' => '5'],
			['current_version_id' => '6'],
			['current_version_id' => '7'],
			['current_version_id' => '8'],
			['current_version_id' => '9'],
			['current_version_id' => '10'],
			['current_version_id' => '11'],
			['current_version_id' => '12'],
			['current_version_id' => '13'],
			['current_version_id' => '14'],
			['current_version_id' => '15'],
			['current_version_id' => '16'],
			['current_version_id' => '17'],
			['current_version_id' => '18'],
			['current_version_id' => '19'],
			['current_version_id' => '20'],
			['current_version_id' => '21'],
			['current_version_id' => '22'],
			['current_version_id' => '23'],
			['current_version_id' => '24'],
			['current_version_id' => '25'],
			['current_version_id' => '26'],
			['current_version_id' => '27'],
			['current_version_id' => '28'],
			['current_version_id' => '29'],
			['current_version_id' => '30'],
			['current_version_id' => '31'],
			['current_version_id' => '32'],
			['current_version_id' => '33'],
			['current_version_id' => '34'],
			['current_version_id' => '35'],
			['current_version_id' => '36'],
			['current_version_id' => '37'],
			['current_version_id' => '38'],
			['current_version_id' => '39'],
			['current_version_id' => '40'],
			['current_version_id' => '41'],
			['current_version_id' => '42'],
			['current_version_id' => '43'],
			['current_version_id' => '44'],
			['current_version_id' => '45'],
			['current_version_id' => '46'],
			['current_version_id' => '47'],
			['current_version_id' => '48'],
			['current_version_id' => '49'],
			['current_version_id' => '50'],
			['current_version_id' => '51'],
			['current_version_id' => '52'],
			['current_version_id' => '53'],
			['current_version_id' => '54'],
			['current_version_id' => '55'],
			['current_version_id' => '56'],
			['current_version_id' => '57'],
			['current_version_id' => '58'],
			['current_version_id' => '59'],
			['current_version_id' => '60'],
			['current_version_id' => '61'],
			['current_version_id' => '62'],
			['current_version_id' => '63'],
			['current_version_id' => '64'],
			['current_version_id' => '65']
		];

		foreach ($masterProducts as $key => $value) {
			MasterProduct::create($value);
		}
	}
}

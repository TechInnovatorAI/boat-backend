<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterAssay;

class MasterAssayTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		MasterAssay::truncate();

		$masterAssays = [
			['name' => 'Urine Calcium', 'description' => 'Description for Urine Calcium'],
			['name' => 'Urine Albumin', 'description' => 'Description for Urine Albumin'],
			['name' => 'Urine Ascorbic Acid', 'description' => 'Description for Urine Ascorbic Acid'],
			['name' => 'Urine Bilirubin', 'description' => 'Description for Urine Bilirubin'],
			['name' => 'Urine Blood', 'description' => 'Description for Urine Blood'],
			['name' => 'Urine Glucose', 'description' => 'Description for Urine Glucose'],
			['name' => 'Urine Leukocytes', 'description' => 'Description for Urine Leukocytes'],
			['name' => 'Urine Nitrite', 'description' => 'Description for Urine Nitrite'],
			['name' => 'Urine Protein', 'description' => 'Description for Urine Protein'],
			['name' => 'Urine Erytrocyten', 'description' => 'Description for Urine Erytrocyten'],
			['name' => 'Urine Specific Gravity', 'description' => 'Description for Urine Specific Gravity'],
			['name' => 'Urine pH', 'description' => 'Description for Urine pH'],
			['name' => 'Urine Ketone', 'description' => 'Description for Urine Ketone'],
			['name' => 'Urine Urobilinogen', 'description' => 'Description for Urine Urobilinogen'],
			['name' => 'Urine Creatinine', 'description' => 'Description for Urine Creatinine'],
		];

		foreach ($masterAssays as $key => $value) {
			MasterAssay::create($value);
		}
	}
}

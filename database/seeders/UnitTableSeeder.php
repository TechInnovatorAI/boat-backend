<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Unit::truncate();

		$units = [
			['name' => 'μg/mL', 'system' => 'Conventional', 'description' => 'micrograms per millilitres'],
			['name' => 'μmol/L', 'system' => 'Conventional', 'description' => 'micromoles per litre'],
			['name' => 'mg/dL', 'system' => 'Conventional', 'description' => 'milligrams per decilitre'],
			['name' => 'g/L', 'system' => 'Conventional', 'description' => 'grams per litre'],
			['name' => 'pH', 'system' => 'Conventional', 'description' => 'acid-basepH'],
			['name' => 'unit/μL', 'system' => 'Conventional', 'description' => 'units per microlitre'],
			['name' => 'Qualitative', 'system' => 'Conventional', 'description' => 'Qualitative'],
			['name' => 'mmol/L', 'system' => 'Conventional', 'description' => 'millimoles per litre'],
			['name' => 'SG', 'system' => 'Conventional', 'description' => 'Specific Gravity'],
			['name' => 'g/dl (%)', 'system' => 'Conventional', 'description' => 'grams per deciliter (%)'],
			['name' => 'mg/L', 'system' => 'Conventional', 'description' => 'milligrams per litre'],
			['name' => '%', 'system' => 'Conventional', 'description' => 'percent'],
		];

		foreach ($units as $key => $unit) {
			Unit::create($unit);
		}
	}
}

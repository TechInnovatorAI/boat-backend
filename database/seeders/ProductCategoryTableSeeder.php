<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategoryTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		ProductCategory::truncate();

		$productCategories = [
			['name' => 'Urine Dipstick', 'description' => 'Urine Dipstick'],
			['name' => 'Lateral Flow Cassette', 'description' => 'Lateral Flow Cassette'],
		];

		foreach ($productCategories as $key => $value) {
			ProductCategory::create($value);
		}
	}
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Product::truncate();

		$products = [
			['name' => 'Combur 5', 'master_product_id' => 1, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1, 'created_by' => 2],
			['name' => 'Combur 10', 'master_product_id' => 2, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1, 'created_by' => 2],
			['name' => 'Alere HcG25', 'master_product_id' => 3, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 2, 'created_by' => 2],
			['name' => 'Combur test prod', 'master_product_id' => 4, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 2, 'created_by' => 2],
			['name' => 'Siemens test', 'master_product_id' => 5, 'version' => '1', 'brand_id' => 2, 'product_category_id' => 1, 'created_by' => 2],

			['name' => 'Combur 9', 'master_product_id' => 6, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Albustix', 'master_product_id' => 7, 'version' => '1', 'brand_id' => 2, 'product_category_id' => 1],
			['name' => 'Uristix', 'master_product_id' => 8, 'version' => '1', 'brand_id' => 2, 'product_category_id' => 1],
			['name' => 'URS-10A', 'master_product_id' => 9, 'version' => '1', 'brand_id' => 7, 'product_category_id' => 1],
			['name' => 'Keto-Diastix', 'master_product_id' => 10, 'version' => '1', 'brand_id' => 8, 'product_category_id' => 1],
			['name' => 'Multistix10SG', 'master_product_id' => 11, 'version' => '1', 'brand_id' => 2, 'product_category_id' => 1],
			['name' => 'Keto-Diastix', 'master_product_id' => 12, 'version' => '1', 'brand_id' => 9, 'product_category_id' => 1],
			['name' => 'Urinary Tract Infection Test', 'master_product_id' => 13, 'version' => '1', 'brand_id' => 10, 'product_category_id' => 1],
			['name' => 'One+Step DUS 8', 'master_product_id' => 14, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'Combur 2', 'master_product_id' => 15, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Combur 3', 'master_product_id' => 16, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Combur 4', 'master_product_id' => 17, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Combur 6', 'master_product_id' => 18, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Combur 7', 'master_product_id' => 19, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'URS-8SG', 'master_product_id' => 20, 'version' => '1', 'brand_id' => 7, 'product_category_id' => 1],
			['name' => 'Atlas Liver Function Test', 'master_product_id' => 21, 'version' => '1', 'brand_id' => 12, 'product_category_id' => 1],
			['name' => 'Atlas Kidney Function Test', 'master_product_id' => 22, 'version' => '1', 'brand_id' => 12, 'product_category_id' => 1],
			['name' => 'Atlas Urinary Tract Infection Test', 'master_product_id' => 23, 'version' => '1', 'brand_id' => 12, 'product_category_id' => 1],
			['name' => 'Atlas Home Diabetes Test', 'master_product_id' => 24, 'version' => '1', 'brand_id' => 12, 'product_category_id' => 1],
			['name' => '10 Parameter', 'master_product_id' => 25, 'version' => '1', 'brand_id' => 17, 'product_category_id' => 1],
			['name' => 'Mission 8N', 'master_product_id' => 26, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'URS-10T', 'master_product_id' => 27, 'version' => '1', 'brand_id' => 27, 'product_category_id' => 1],
			['name' => 'Combiscreen mALB/CREA', 'master_product_id' => 28, 'version' => '1', 'brand_id' => 15, 'product_category_id' => 1],
			['name' => 'DIA PHAN', 'master_product_id' => 29, 'version' => '1', 'brand_id' => 16, 'product_category_id' => 1],
			['name' => 'One+Step DUS11', 'master_product_id' => 30, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'One+Step DUS10', 'master_product_id' => 31, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'CYBOW 11', 'master_product_id' => 32, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'URS-11A', 'master_product_id' => 33, 'version' => '1', 'brand_id' => 7, 'product_category_id' => 1],
			['name' => '10 Parameter', 'master_product_id' => 34, 'version' => '1', 'brand_id' => 13, 'product_category_id' => 1],
			['name' => 'Ketone Test Strips', 'master_product_id' => 35, 'version' => '1', 'brand_id' => 17, 'product_category_id' => 1],
			['name' => 'Mission 14C', 'master_product_id' => 36, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'Mission 9NW', 'master_product_id' => 37, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'Mission 8U', 'master_product_id' => 38, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'pH Test Strips', 'master_product_id' => 39, 'version' => '1', 'brand_id' => 17, 'product_category_id' => 1],
			['name' => 'Mission UTI Test Strips', 'master_product_id' => 40, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'DEKA PHAN LEUCO', 'master_product_id' => 41, 'version' => '1', 'brand_id' => 16, 'product_category_id' => 1],
			['name' => 'Chemstrip 5 OB', 'master_product_id' => 42, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Chemstrip 10 with SG', 'master_product_id' => 43, 'version' => '1', 'brand_id' => 1, 'product_category_id' => 1],
			['name' => 'Uri-Chek 10SG', 'master_product_id' => 44, 'version' => '1', 'brand_id' => 18, 'product_category_id' => 1],
			['name' => 'Blemastrip pH-Teststreifen (5,6 - 8,0)', 'master_product_id' => 45, 'version' => '1', 'brand_id' => 19, 'product_category_id' => 1],
			['name' => 'Mission 10U', 'master_product_id' => 46, 'version' => '1', 'brand_id' => 5, 'product_category_id' => 1],
			['name' => 'Life2O 14 Parameter Set', 'master_product_id' => 47, 'version' => '1', 'brand_id' => 20, 'product_category_id' => 1],
			['name' => 'Home Check-Up 14 Tests', 'master_product_id' => 48, 'version' => '1', 'brand_id' => 21, 'product_category_id' => 1],
			['name' => 'Reactif 11M', 'master_product_id' => 49, 'version' => '1', 'brand_id' => 22, 'product_category_id' => 1],
			['name' => 'Urinalysis Reagent Strips 11H', 'master_product_id' => 50, 'version' => '1', 'brand_id' => 23, 'product_category_id' => 1],
			['name' => 'Areta 10 Parameter', 'master_product_id' => 51, 'version' => '1', 'brand_id' => 24, 'product_category_id' => 1],
			['name' => 'Dirui H10', 'master_product_id' => 52, 'version' => '1', 'brand_id' => 25, 'product_category_id' => 1],
			['name' => 'MedLab URS-11', 'master_product_id' => 53, 'version' => '1', 'brand_id' => 26, 'product_category_id' => 1],
			['name' => 'URS-10T', 'master_product_id' => 54, 'version' => '1', 'brand_id' => 14, 'product_category_id' => 1],
			['name' => 'Urinox10', 'master_product_id' => 55, 'version' => '1', 'brand_id' => 28, 'product_category_id' => 1],
			['name' => 'Combiscreen 11 SYS Plus', 'master_product_id' => 56, 'version' => '1', 'brand_id' => 15, 'product_category_id' => 1],
			['name' => 'One+Step DUS12AC', 'master_product_id' => 57, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'One+Step DUS 3C', 'master_product_id' => 58, 'version' => '1', 'brand_id' => 11, 'product_category_id' => 1],
			['name' => 'Urin-Kontrolltest5', 'master_product_id' => 59, 'version' => '1', 'brand_id' => 30, 'product_category_id' => 1],
			['name' => 'Combi 11', 'master_product_id' => 60, 'version' => '1', 'brand_id' => 4, 'product_category_id' => 1],
			['name' => 'UTI KIT', 'master_product_id' => 61, 'version' => '1', 'brand_id' => 31, 'product_category_id' => 1],
			['name' => 'Dirui H14-Ca', 'master_product_id' => 62, 'version' => '1', 'brand_id' => 25, 'product_category_id' => 1],
			['name' => 'Medi-Test Glucose', 'master_product_id' => 63, 'version' => '1', 'brand_id' => 3, 'product_category_id' => 1],

		];

		foreach ($products as $key => $value) {
			Product::create($value);
		}
	}
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConsentText;

class ConsentTextTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		ConsentText::truncate();

		$consentTexts = [
			['type' => 'terms', 'text' => 'Text for Terms&Condition', 'version' => 1, 'language_id' => 1, 'approval_status' => 1, 'approved_by' => 2, 'is_released' => 1],
			['type' => 'privacy', 'text' => 'Text for Privacy&Policy', 'version' => 1, 'language_id' => 1, 'approval_status' => 1, 'approved_by' => 2, 'is_released' => 1],
			['type' => 'marketing', 'text' => 'Text for Marketing', 'version' => 1, 'language_id' => 1, 'approval_status' => 1, 'approved_by' => 2, 'is_released' => 1],
		];

		foreach ($consentTexts as $key => $value) {
			ConsentText::create($value);
		}
	}
}

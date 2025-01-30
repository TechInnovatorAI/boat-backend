<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AppConfiguration;

class AppConfigurationTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		AppConfiguration::truncate();

		$defaultRules = '{"rule1": "^(?=.*?[#?!@$%^&*-])","rule2": "^(?=.*?[#?!@$%^&*-])","rule3": "^(?=.*[a-z])","rule4": "^(abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz|012|123|234|345|456|567|678|789)"}';

		$appConfigurations = [
			['key' => 'app_status', 'value' => 1],
			['key' => 'maintenance_mode_title', 'value' => 'We are in the maintenance mode'],
			['key' => 'maintenance_mode_description', 'value' => 'Please try again later'],
			['key' => 'password_rules', 'value' => str_replace('/\s+/', '', $defaultRules)],
		];

		foreach ($appConfigurations as $key => $value) {
			AppConfiguration::create($value);
		}
	}
}

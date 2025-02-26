<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminsTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Admin::truncate();

		$admins = [
			['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'admin@example.com', 'password' => '$2y$10$t47H.zGHxZA18JBZoZrWhOy9hz2ElVUikZrZDdW.2MLuV.VBA8O8.', 'country' => 1, 'role' => 1, 'status' => 1, 'created_at' => NOW(), 'updated_at' => NOW()],
		];

		foreach ($admins as $key => $value) {
			Admin::create($value);
		}
	}
}

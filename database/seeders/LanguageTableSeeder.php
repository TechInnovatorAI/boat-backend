<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Language::query()->delete();

        $countries = [
            ['name' => 'English', 'short_name' => 'EN', 'status' => 1],
            ['name' => 'Spanish', 'short_name' => 'ES', 'status' => 1],
            ['name' => 'French', 'short_name' => 'FR', 'status' => 1],
            ['name' => 'German', 'short_name' => 'DE', 'status' => 1],
            ['name' => 'Arabic', 'short_name' => 'AR', 'status' => 1]
        ];

        foreach ($countries as $key => $value) {
            Language::create($value);
        }
    }
}

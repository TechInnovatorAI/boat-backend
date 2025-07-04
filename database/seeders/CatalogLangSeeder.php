<?php

namespace Database\Seeders;

use App\Models\CatalogLang;
use App\Models\RequirementSource;
use App\Models\RequirementCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogLangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $langs = [
            [
                'id' => 1,
                'language_id' => '1', // en
                'text' => 'National or international regulations',
                'langable_type' => 'App\Models\RequirementCategory',
                'langable_id' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'language_id' => '4', // de
                'text' => 'Nationale oder internationale Vorschriften',
                'langable_type' => 'App\Models\RequirementCategory',
                'langable_id' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'language_id' => '3', // de
                'text' => 'Réglementations nationales ou internationales',
                'langable_type' => 'App\Models\RequirementCategory',
                'langable_id' => 1,
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

        ];

        foreach ($langs as $key => $lang) {
            CatalogLang::create($lang);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\ClauseTexts;
use Illuminate\Database\Seeder;

class ClauseTextsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ClauseTexts::truncate();

        $clauseTexts = [
            [
                'id' => 1,
                'clause_id' => 1, // title
                'language_id' => 4, // German
                'text' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',

            ],
            [
                'id' => 2,
                'clause_id' => '1', // Title
                'language_id' => '1', // English
                'text' => 'Ordinance on Swiss Yachts at Sea (Yacht Ordinance)',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',

            ],
            [
                'id' => 3,
                'clause_id' => '2', // Article
                'language_id' => '4', // German
                'text' => 'Eintragung schweizerischer Jachten zur See Schweizerische Jachten',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
            [
                'id' => 4,
                'clause_id' => '2', // Article
                'language_id' => '1', // English
                'text' => 'Registration of Swiss yachts at sea Swiss yachts',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
            [
                'id' => 5,
                'clause_id' => '3', // Clause
                'language_id' => '4', // German
                'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schwei-zerischen Jachtregister eingetragen sind.',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
            [
                'id' => 6,
                'clause_id' => '3', // Clause
                'language_id' => '1', // English
                'text' => 'Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register.',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
            [
                'id' => 7,
                'clause_id' => '4', // 1.2
                'language_id' => '4', // German
                'text' => 'Einziger Registerhafen der schweizerischen Jachten ist Basel.',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
            [
                'id' => 8,
                'clause_id' => '4', // 1.2
                'language_id' => '1', // English
                'text' => 'The only port of registry for Swiss yachts is Basel.',
                'created_at' => '2025-01-01 18:30:00',
                'updated_at' => '2025-01-01 18:30:00',
            ],
        ];

        foreach ($clauseTexts as $key => $clauseText) {
            ClauseTexts::create($clauseText);

        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\RegulationClause;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegulationClauseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegulationClause::truncate();

        $regulationClauses = [
            // Swiss Yacht Regulations
            [
                'id' => 1,
                'document_node_id' => 1,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => 4, // German
                'text' => 'Art 1 Eintragung schweizerischer Jachten zur See',
            ],
            [
                'id' => 2,
                'document_node_id' => 1,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => '1', // English
                'text' => 'Art 1 Registration of Swiss sea going yachts.',
            ],
            [
                'id' => 3,
                'document_node_id' => 2,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => '4', // German
                'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind.', // Article 1.1
            ],
            [
                'id' => 4,
                'document_node_id' => 2,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => '1', // English
                'text' => 'Art 1 Swiss Yachts',
            ],
            // new clause
            [
                'id' => 5,
                'document_node_id' => 3,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => '4', // German
                'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind.',
            ],
            [
                'id' => 6,
                'document_node_id' => 3,
                'regulation_id' => 1, // Swiss Yacht Verodnung
                'language_id' => '1', // English
                'text' => 'Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register.',
            ],
        ];


        foreach ($regulationClauses as $key => $regulationClause) {
            RegulationClause::create($regulationClause);

        }
    }
}
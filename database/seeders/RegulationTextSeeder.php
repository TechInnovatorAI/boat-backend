<?php

namespace Database\Seeders;

use App\Models\RegulationText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegulationTextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegulationText::truncate();

        $regulationClauses = [
            // German Entries (language_id = 4)
            [
                'id' => 1,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => null,
                'sort_order' => 1,
                'reference' => 'Titel',
                'text' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
            ],
            [
                'id' => 3,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 1,
                'sort_order' => 1,
                'reference' => 'Art. 1',
                'text' => 'Schweizerische Jachten',
            ],
            [
                'id' => 5,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 3,
                'sort_order' => 0,
                'reference' => '1.1',
                'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind.',
            ],
            [
                'id' => 7,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 3,
                'sort_order' => 0,
                'reference' => '1.2',
                'text' => 'Einziger Registerhafen der schweizerischen Jachten ist Basel.',
            ],
            [
                'id' => 9,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 3,
                'sort_order' => 0,
                'reference' => '1.3',
                'text' => 'Schweizerische Jachten führen die Schweizer Flagge gemäss Artikel 3 des Seeschifffahrtsgesetzes. Das Schweizerische Seeschifffahrtsamt kann Eigentümern, die Mitglieder nautischer Vereine schweizerischen Charakters sind, gestatten, die Schweizer Flagge für Jachten mit einem Vereinsemblem zu ergänzen, sofern dadurch keine Verwechslung mit einer ausländischen Flagge entsteht.',
            ],
            [
                'id' => 11,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 1,
                'sort_order' => 2,
                'reference' => 'Art. 2',
                'text' => 'Schweizerisches Jachtregister Behörden',
            ],
            [
                'id' => 13,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 11,
                'sort_order' => 1,
                'reference' => '2.1',
                'text' => 'Das Schweizerische Seeschifffahrtsamt führt das Schweizerische Jachtregister.',
            ],
            [
                'id' => 15,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 13,
                'sort_order' => 2,
                'reference' => '2.2',
                'text' => 'Das Beschwerdeverfahren gegen Verfügungen des Schweizerischen Seeschifffahrtsamtes richtet sich nach den allgemeinen Bestimmungen über die Bundesrechtspflege.4',
            ],
            [
                'id' => 17,
                'regulation_id' => 1,
                'language_id' => 4,
                'source_id' => null,
                'parent_id' => 13,
                'sort_order' => 3,
                'reference' => '2.3',
                'text' => 'Das Eidgenössische Departement für auswärtige Angelegenheiten kann Ausführungsvorschriften und Weisungen für die Einrichtung und Führung des Schweizerischen Jachtregisters erlassen.',
            ],

            // English Entries (language_id = 1)
            [
                'id' => 2,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 1,
                'parent_id' => null,
                'sort_order' => 1,
                'reference' => 'Titel',
                'text' => 'Ordinance on Swiss yachts at sea (Yacht Ordinance)',
            ],
            [
                'id' => 4,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 3,
                'parent_id' => 2,
                'sort_order' => 1,
                'reference' => 'Art. 1',
                'text' => 'Swiss Yachts',
            ],
            [
                'id' => 6,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 5,
                'parent_id' => 4,
                'sort_order' => 0,
                'reference' => '1.1',
                'text' => 'Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register.',
            ],
            [
                'id' => 8,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 7,
                'parent_id' => 4,
                'sort_order' => 0,
                'reference' => '1.2',
                'text' => 'The only port of registry for Swiss yachts is Basel.',
            ],
            [
                'id' => 10,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 9,
                'parent_id' => 4,
                'sort_order' => 0,
                'reference' => '1.3',
                'text' => 'Swiss yachts fly the Swiss flag in accordance with Article 3 of the Maritime Navigation Act. The Swiss Maritime Office may permit owners who are members of nautical associations of Swiss character to supplement the Swiss flag for yachts with an association emblem, provided this does not cause confusion with a foreign flag.',
            ],
            [
                'id' => 12,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 11,
                'parent_id' => 2,
                'sort_order' => 2,
                'reference' => 'Art. 2',
                'text' => 'Swiss Yacht Register Authorities',
            ],
            [
                'id' => 14,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 13,
                'parent_id' => 12,
                'sort_order' => 1,
                'reference' => '2.1',
                'text' => 'The Swiss Maritime Office maintains the Swiss Yacht Register.',
            ],
            [
                'id' => 16,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 15,
                'parent_id' => 12,
                'sort_order' => 2,
                'reference' => '2.2',
                'text' => 'The appeal procedure against decisions of the Swiss Maritime Office is governed by the general provisions on the administration of federal justice.4',
            ],
            [
                'id' => 18,
                'regulation_id' => 1,
                'language_id' => 1,
                'source_id' => 17,
                'parent_id' => 12,
                'sort_order' => 3,
                'reference' => '2.3',
                'text' => 'The Federal Department of Foreign Affairs may issue implementing regulations and instructions for the establishment and maintenance of the Swiss Yacht Register.',
            ],
        ];

        foreach ($regulationClauses as $key => $regulationClause) {
            RegulationText::create($regulationClause);

        }
    }
}
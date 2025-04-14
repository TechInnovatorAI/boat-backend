<?php

namespace Database\Seeders;

use App\Models\ClauseText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClauseTextsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ClauseText::truncate();

        $swissYachtRegulation = DB::table('regulations')->where('title', 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)')->first();

        $chClauses = DB::table('clauses')->where('regulation_id', '$swissYachtRegulation->id')->first();

        // --- UK Work Boat ---

        $ukMcaRegulation = DB::table('regulations')->where('title', 'The Workboat Code')->pluck('id');

        $ukClause_1 = DB::table('clauses')->where('regulation_id', $ukMcaRegulation)->where('clause_ref', 1)->pluck('id')->first();

        $ukClause_1_1 = DB::table('clauses')->where('regulation_id', $ukMcaRegulation)->where('clause_ref', 1.1)->pluck
        ('id')->first();

        $ukClause_1_2 = DB::table('clauses')->where('regulation_id', $ukMcaRegulation)->where('clause_ref', 1.2)->pluck
        ('id')->first();

        $ukClause_1_3 = DB::table('clauses')->where('regulation_id', $ukMcaRegulation)->where('clause_ref', 1.3)->pluck
        ('id')->first();

        $clauseTexts = [
            // Swiss Yacht Regulations
            [
                'clause_id' => 1, // title
                'language_id' => 4, // German
                'text' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)',
            ],
            [
                'clause_id' => '1', // Title
                'language_id' => '1', // English
                'text' => 'Ordinance on Swiss Yachts at Sea (Yacht Ordinance)',
            ],
            [
                'clause_id' => '2', // Article
                'language_id' => '4', // German
                'text' => 'Eintragung schweizerischer Jachten zur See Schweizerische Jachten',
            ],
            [
                'clause_id' => '2', // Article
                'language_id' => '1', // English
                'text' => 'Registration of Swiss yachts at sea Swiss yachts',
            ],
            // new clause
            [
                'clause_id' => '3', // Clause
                'language_id' => '4', // German
                'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind.',
            ],
            [
                'clause_id' => '3', // Clause
                'language_id' => '1', // English
                'text' => 'Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register.',
            ],
            [
                'clause_id' => '4', // 1.2
                'language_id' => '4', // German
                'text' => 'Einziger Registerhafen der schweizerischen Jachten ist Basel.',
            ],
            [
                'clause_id' => '4', // 1.2 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'The only port of registry for Swiss yachts is Basel.',
            ],
            [
                'clause_id' => '5', // 1.3
                'language_id' => '4', // German
                'text' => 'Schweizerische Jachten führen die Schweizer Flagge gemäss Artikel 3 des Seeschiff-fahrtsgesetzes. Das Schweizerische Seeschifffahrtsamt kann Eigentümern, die Mit-glieder nautischer Vereine schweizerischen Charakters sind, gestatten, die Schweizer Flagge für Jachten mit einem Vereinsemblem zu ergänzen, sofern dadurch keine Ver-wechslung mit einer ausländischen Flagge entsteht.',
            ],
            [
                'clause_id' => '5', // 1.3 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'Swiss yachts fly the Swiss flag in accordance with Article 3 of the Maritime Navigation Act. The Swiss Maritime Navigation Office may permit owners who are members of nautical associations of Swiss character to supplement the Swiss flag for yachts with an association emblem, provided this does not cause confusion with a foreign flag.',
            ],
            [
                'clause_id' => '6', // Art 2 Swiss Jacht Verordnung
                'language_id' => '4', // German
                'text' => 'Schweizerisches Jachtregister Behörden',
            ],
            [
                'clause_id' => '6', // Art 2 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'Swiss Yacht Register Authorities',
            ],
            [
                'clause_id' => '7', // Art 2.1 Swiss Jacht Verordnung
                'language_id' => '4', // German
                'text' => 'Das Schweizerische Seeschifffahrtsamt führt das Schweizerische Jachtregister.',
            ],
            [
                'clause_id' => '7', // 2.1 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'The Swiss Maritime Office maintains the Swiss Yacht Register.',
            ],
            // new clause
            [
                'clause_id' => '8', // Art 2.1 Swiss Jacht Verordnung
                'language_id' => '4', // German
                'text' => 'Das Beschwerdeverfahren gegen Verfügungen des Schweizerischen Seeschifffahrts-amtes richtet sich nach den allgemeinen Bestimmungen über die Bundesrechtspflege.4',
            ],
            [
                'clause_id' => '8', // 2.1 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'The appeal procedure against decisions of the Swiss Maritime Office is governed by the general provisions on the administration of federal justice.4',
            ],
            // new clause
            [
                'clause_id' => '9', // Art 2.1 Swiss Jacht Verordnung
                'language_id' => '4', // German
                'text' => 'Das Eidgenössische Departement für auswärtige Angelegenheiten kann Ausfüh-rungsvorschriften und Weisungen für die Einrichtung und Führung des Schweizeri-schen Jachtregisters erlassen.',
            ],
            [
                'clause_id' => '9', // 2.1 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'The Federal Department of Foreign Affairs may issue implementing regulations and instructions for the establishment and maintenance of the Swiss Yacht Register.',
            ],
            // new clause
            [
                'clause_id' => 10, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => '4', // German
                'text' => 'Inhalt',
            ],
            [
                'clause_id' => 10, // 2.1 Swiss Jacht Verordnung
                'language_id' => '1', // English
                'text' => 'Contents',
            ],
            // new clause
            [
                'clause_id' => 11, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Jede in das Schweizerische Jachtregister aufgenommene Jacht erhält ein besonderes Blatt und eine Ordnungsnummer.',
            ],
            [
                'clause_id' => 11, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Each yacht registered in the Swiss Yacht Register receives a special sheet and a serial number.',
            ],
            [ // new clause
                'clause_id' => 12, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Auf dem Registerblatt werden eingetragen:',
            ],
            [
                'clause_id' => 12, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'The following are entered on the register sheet:',
            ],
            [ // new clause
                'clause_id' => 13, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Name, Vorname, Geburtsdatum und Wohnsitz des Eigentümers oder bei juristischen Personen Firma oder Name und Sitz der juristischen Person;',
            ],
            [
                'clause_id' => 13, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Surname, first name, date of birth and place of residence of the owner or, in the case of legal entities, company name or name and registered office of the legal entity;',
            ],
            [ // new clause
                'clause_id' => 14, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Name der Jacht;',
            ],
            [
                'clause_id' => 14, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Name of the yacht;',
            ],
            [ // new clause
                'clause_id' => 15, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Zeit und Ort des Baues und Name des Erbauers der Jacht;',
            ],
            [
                'clause_id' => 15, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Time and place of construction and name of the builder of the yacht;',
            ],
            [ // new clause
                'clause_id' => 16, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Länge, Breite, Tiefgang oder Seitenhöhe und Verdrängung der Jacht;',
            ],
            [
                'clause_id' => 16, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Length, width, draught or hull height and displacement of the yacht;',
            ],
            [ // new clause
                'clause_id' => 17, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'Gattung und Baustoff der Jacht;',
            ],
            [
                'clause_id' => 17, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'Type and material of the yacht;',
            ],
            [ // new clause
                'clause_id' => 18, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'bei Segeljachten die Segelfläche am Wind und die Anzahl der Masten, bei Jachten mit mechanischer Antriebskraft Anzahl, Art und Leistung der Motoren;',
            ],
            [
                'clause_id' => 18, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'for sailing yachts, the sail area upwind and the number of masts; for yachts with mechanical propulsion, the number, type and power of the engines;',
            ],
            [ // new clause
                'clause_id' => 19, // Art 2.1 Swiss Jacht Verordnung
                'language_id' => 4, // German
                'text' => 'bei Jachten, die mit Radiotelephonie ausgerüstet sind, das Rufzeichen.',
            ],
            [
                'clause_id' => 19, // 2.1 Swiss Jacht Verordnung
                'language_id' => 1, // English
                'text' => 'for yachts equipped with radiotelephony, the call sign.',
            ],


            // --- UK MCA Small Workboat Code ---
            [
                'clause_id' => $ukClause_1, // Section 1
                'language_id' => '1', // English
                'text' => 'Foreword<br>Introduction.',
            ],
            [
                'clause_id' => $ukClause_1_1, // Section 1
                'language_id' => '1', // English
                'text' => 'This Code applies to workboats that operate to sea, and to all dedicated pilot boats operating either at sea or in categorised waters.',
            ],
            [
                'clause_id' => $ukClause_1_2, // Section 1
                'language_id' => '1', // English
                'text' => 'This Code applies to such vessels in commercial use, other than when in use for recreational, sport or pleasure, for which there are more appropriate codes.',
            ],
            [
                'clause_id' => $ukClause_1_3, // Section 1
                'language_id' => '1', // English
                'text' => 'This Code can also be used for barges, pontoons, and similar small vessels when under tow, as specified in section 26.',
            ]

        ];


        foreach ($clauseTexts as $key => $clauseText) {
            ClauseText::create($clauseText);

        }
    }
}
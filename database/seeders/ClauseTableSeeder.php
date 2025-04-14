<?php

namespace Database\Seeders;

use App\Models\Clause;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClauseTableSeeder extends Seeder
{
    public function run(): void
    {
        Clause::query()->delete();

        $swissYachtRegulation = DB::table('regulations')->where('title', 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)')->first();

        $ukWorkBoatRegulation = DB::table('regulations')->where('title', 'The Workboat Code')->first();

        $docStructureTitle = DB::table('document_structures')->where('name', 'Title')->first();

        $docStructureArticle = DB::table('document_structures')->where('name', 'Article')->first();

        $docStructureSection = DB::table('document_structures')->where('name', 'Section')->first();

        $docStructureClause = DB::table('document_structures')->where('name', 'Clause')->first();

        $clauses = [
            [
                'id' => 1,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => 'Title',
                'sort_order' => 1,
                'document_structure_id' => $docStructureTitle->id, // Title
            ],
            [
                'id' => 2,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => 'Art. 1',
                'sort_order' => '2',
                'document_structure_id' => $docStructureArticle->id, // Article
            ],
            [
                'id' => 3,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '1.1',
                'sort_order' => '3',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [
                'id' => 4,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '1.2',
                'sort_order' => '4',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [
                'id' => 5,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '1.3',
                'sort_order' => '5',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [
                'id' => 6,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => 'Art. 2',
                'sort_order' => '6',
                'document_structure_id' => $docStructureArticle->id, // Article
            ],
            [
                'id' => 7,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '2.1',
                'sort_order' => '7',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [
                'id' => 8,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '2.2',
                'sort_order' => '8',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 9,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '2.3',
                'sort_order' => '9',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Article 3
                'id' => 10,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => 'Art. 3',
                'sort_order' => '10',
                'document_structure_id' => $docStructureArticle->id, // Article
            ],
            [ // Clause
                'id' => 11,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.1',
                'sort_order' => '11',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 12,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2',
                'sort_order' => '12',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 13,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 a.',
                'sort_order' => '13',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 14,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 b.',
                'sort_order' => '14',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 15,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 c.',
                'sort_order' => '15',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 16,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 d.',
                'sort_order' => '16',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 17,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 e.',
                'sort_order' => '17',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 18,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 f.',
                'sort_order' => '18',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],
            [ // Clause
                'id' => 19,
                'regulation_id' => $swissYachtRegulation->id, // Swiss Jachtenverordnung
                'clause_ref' => '3.2 g.',
                'sort_order' => '19',
                'document_structure_id' => $docStructureClause->id, // Clause
            ],


            // --- UK MCA WORK BOAT CODE ---
            [
                'regulation_id' => $ukWorkBoatRegulation->id, // UK Work Boats
                'clause_ref' => '1',
                'sort_order' => '1',
                'document_structure_id' => $docStructureSection->id, // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'regulation_id' => $ukWorkBoatRegulation->id, // UK Work Boats
                'clause_ref' => '1.1',
                'sort_order' => '2',
                'document_structure_id' => $docStructureClause->id, // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'regulation_id' => $ukWorkBoatRegulation->id, // UK Work Boats
                'clause_ref' => '1.2',
                'sort_order' => '3',
                'document_structure_id' => $docStructureClause->id, // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'regulation_id' => $ukWorkBoatRegulation->id, // UK Work Boats
                'clause_ref' => '1.3',
                'sort_order' => '4',
                'document_structure_id' => $docStructureClause->id, // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],


        ];

        foreach ($clauses as $key => $clause) {
            Clause::create($clause);

        }
    }
}

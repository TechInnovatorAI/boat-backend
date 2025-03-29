<?php

namespace Database\Seeders;

use App\Models\Clause;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClauseTableSeeder extends Seeder
{
    public function run(): void
    {
        Clause::truncate();

        $clauses = [
            [
                'id' => 1,
                'regulation_id' => 1, // Swiss Jachtenverordnung
                'clause_ref' => '',
                'sort_order' => 1,
                'document_structure_id' => 1, // Title
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '2',
                'regulation_id' => '1', // Swiss Jachtenverordnung
                'clause_ref' => 'Art. 1',
                'sort_order' => '2',
                'document_structure_id' => '3', // Article
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '3',
                'regulation_id' => '1', // Swiss Jachtenverordnung
                'clause_ref' => '1.1',
                'sort_order' => '3',
                'document_structure_id' => '4', // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '4',
                'regulation_id' => '1', // Swiss Jachtenverordnung
                'clause_ref' => '1.2',
                'sort_order' => '3',
                'document_structure_id' => '4', // Clause
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],

        ];

        foreach ($clauses as $key => $clause) {
            Clause::create($clause);

        }
    }
}

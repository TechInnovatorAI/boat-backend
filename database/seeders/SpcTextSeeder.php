<?php

namespace Database\Seeders;

use App\Models\SpcText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpcTextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpcText::truncate();

        $spcTexts = [
            // German (language_id = 4)
                [
                    "id" => 1,
                    "spc_node_id" => 1,
                    "language_id" => 1,
                    "identifier" => "System",
                    "text" => "Test id 1",
                    "is_translation" => null,
                ],
                [
                    "id" => 2,
                    "spc_node_id" => 2,
                    "language_id" => 1,
                    "identifier" => "Sub-System",
                    "text" => "Test id 2",
                    "is_translation" => 1

                ],
                [
                    "id" => 3,
                    "spc_node_id" => 3,
                    "language_id" => 1,
                    "identifier" => "Assembly",
                    "text" => "Gardner Control Lever",
                    "is_translation" => null,
                ],
                [
                    "id" => 4,
                    "spc_node_id" => 4,
                    "language_id" => 1,
                    "identifier" => "Sub-System",
                    "text" => "Test id 4",
                    "is_translation" => 1
                ],
                [
                    "id" => 5,
                    "spc_node_id" => 5,
                    "language_id" => 1,
                    "identifier" => "Assembly",
                    "text" => "Not sure",
                    "is_translation" => 1
                ],
            ];

        foreach ($spcTexts as $key => $spcText) {
            SpcText::create($spcText);
        }
    }
}
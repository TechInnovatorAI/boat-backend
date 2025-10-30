<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqChkNodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('req_chk_nodes')->delete();

        DB::table('req_chk_nodes')->insert([
            // swiss yacht regs Clause requiremnts
            // clause 3.2a
            [
                "id" => 1,
                "req_node_id" => 15, // clause 3.2a
                "text" => "Given Private Owner then Surname of owner",
                "sort_order" => 1,
            ],
            [
                "id" => 2,
                "req_node_id" => 15, // clause 3.2a
                "text" => "Given Private Owner then DOB of owner",
                "sort_order" => 1,
            ],
            [
                "id" => 3,
                "req_node_id" => 15, // clause 3.2a
                "text" => "Given Corporate owner then name of Legal entity",
                "sort_order" => 1,
            ],
            [
                "id" => 4,
                "req_node_id" => 15, // clause 3.2a
                "text" => "Address of Owner",
                "sort_order" => 1,
            ],
            // clause 3.2b
            [
                "id" => 5,
                "req_node_id" => 16, // clause 3.2b
                "text" => "Address of Owner",
                "sort_order" => 1,
            ],
            // clause 3.2c
            [
                "id" => 6,
                "req_node_id" => 17,
                "text" => "Address of Owner",
                "sort_order" => 1,
            ],
            [
                "id" => 7,
                "req_node_id" => 17,
                "text" => "Address of Owner",
                "sort_order" => 1,
            ],
            [
                "id" => 8,
                "req_node_id" => 17,
                "text" => "Address of Owner",
                "sort_order" => 1,
            ],
            // clause 3.2d
            [
                "id" => 9,
                "req_node_id" => 18,
                "text" => "Length on certificate matches boat LOA",
                "sort_order" => 1,
                // "catalog_measure_id" => 1, // LOA
            ],
            [
                "id" => 10,
                "req_node_id" => 18,
                "text" => "Width on certificate matches boat Beam",
                "sort_order" => 1,
                // "catalog_measure_id" => 3, // Beam
                // 'spc_node_type' => 7 // Yacht registration certificate
            ],
            [
                "id" => 11,
                "req_node_id" => 18,
                "text" => "Draft on certificate matches boat Width",
                "sort_order" => 1,
            ],
            [
                "id" => 12,
                "req_node_id" => 18,
                "text" => "Freeboard on certificate matches boat Freeboard",
                "sort_order" => 1,
            ],
            [
                "id" => 13,
                "req_node_id" => 18,
                "text" => "Displacement on certificate matches boat Displacement",
                "sort_order" => 1,
            ],
            // clause 3.2e
            [
                "id" => 14,
                "req_node_id" => 19,
                "text" => "Type of yacht on certificate matches boat type",
                "sort_order" => 1,
            ],
            [
                "id" => 15,
                "req_node_id" => 19,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            // clause 3.2f
            [
                "id" => 16,
                "req_node_id" => 20,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            [
                "id" => 17,
                "req_node_id" => 20,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            [
                "id" => 18,
                "req_node_id" => 20,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            [
                "id" => 19,
                "req_node_id" => 20,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            [
                "id" => 20,
                "req_node_id" => 20,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            // clause 3.2g
            [
                "id" => 21,
                "req_node_id" => 21,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],
            // clause 3.3
            [
                "id" => 22,
                "req_node_id" => 22,
                "text" => "Construction material on certificate matches boat construction material",
                "sort_order" => 1,
            ],


        ]);
    }
}

/*
[
    "id" => 31,
    "req_node_id" => 16,
    "language_id" => 4,
    "is_translation" => null,
    "identifier" => "Efordnis",
    "text" => "Name des Eigentümers"
],
                [
                    "id" => 32,
                    "req_node_id" => 16,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Given Private Owner then Surname of owner"
                ],
                [
                    "id" => 33,
                    "req_node_id" => 17,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Geburtsdatum des Eigentümers."
                ],
                [
                    "id" => 34,
                    "req_node_id" => 17,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Given Private Owner then DOB of owner"
                ],
                [
                    "id" => 35,
                    "req_node_id" => 18,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Name der juristischen Person;"
                ],
                [
                    "id" => 36,
                    "req_node_id" => 18,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Given Corporate owner then name of Legal entity"
                ],
                [
                    "id" => 37,
                    "req_node_id" => 19,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Wohnsitz des Eigentümers oder juristischen Personen"
                ],
                [
                    "id" => 38,
                    "req_node_id" => 19,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Adress of Owner"
                ],
   [
       "id" => 41,
       "req_node_id" => 21,
       "language_id" => 4,
       "is_translation" => null,
       "identifier" => "Efordnis",
       "text" => "Name der Jacht ist auf das blatt FIX THIS"
   ],
                [
                    "id" => 42,
                    "req_node_id" => 21,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Name of the yacht is correctly printed on the certificate"
                ],

   [
       "id" => 45,
       "req_node_id" => 23,
       "language_id" => 4,
       "is_translation" => null,
       "identifier" => "Efordnis",
       "text" => "Zeit des Baues"
   ],
                [
                    "id" => 46,
                    "req_node_id" => 23,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Correct date of construction is printed on certificate."
                ],
                [
                    "id" => 47,
                    "req_node_id" => 24,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Ort des Baues"
                ],
                [
                    "id" => 48,
                    "req_node_id" => 24,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Location of construction"
                ],
                [
                    "id" => 49,
                    "req_node_id" => 25,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Name des erbauers der Jacht"
                ],
                [
                    "id" => 50,
                    "req_node_id" => 25,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Name of the yacht builder"
                ],

[
    "id" => 53,
    "req_node_id" => 27,
    "language_id" => 4,
    "is_translation" => null,
    "identifier" => "Efordnis",
    "text" => "Richtige Länge is auf dem blatt gedruckt."
],
                [
                    "id" => 54,
                    "req_node_id" => 27,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct length is printed on the certificate"
                ],
                [
                    "id" => 55,
                    "req_node_id" => 28,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Richtige Breite is auf dem blatt gedruckt."
                ],
                [
                    "id" => 56,
                    "req_node_id" => 28,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct width is printed on the certificate"
                ],
                [
                    "id" => 57,
                    "req_node_id" => 29,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Richtige Tiefgang ist auf dem blatt gedruckt."
                ],
                [
                    "id" => 58,
                    "req_node_id" => 29,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct depth is printed on the certificate"
                ],
                [
                    "id" => 59,
                    "req_node_id" => 30,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Richtige Seitenhohe ist auf dem blatt gedruckt."
                ],
                [
                    "id" => 60,
                    "req_node_id" => 30,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct Freeboard is printed on the certificate"
                ],
                [
                    "id" => 61,
                    "req_node_id" => 31,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Richtige Verdrangung ist auf dem blatt gedruckt."
                ],
                [
                    "id" => 62,
                    "req_node_id" => 31,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct displacement is printed on the certificate"
                ],

                [
                    "id" => 65,
                    "req_node_id" => 33,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Die richtige Gattung ist auf dem blatt gedruckit"
                ],
                [
                    "id" => 66,
                    "req_node_id" => 33,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correcy yacht type is printed on the certificate."
                ],
                [
                    "id" => 67,
                    "req_node_id" => 34,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Die richtige Baustoff der Jacht ist auf dem Blatt gedruckt."
                ],
                [
                    "id" => 68,
                    "req_node_id" => 34,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The correct material is printed on the certificate."
                ],
                [
                    "id" => 71,
                    "req_node_id" => 36,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
                [
                    "id" => 72,
                    "req_node_id" => 36,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "for sailing yachts, the sail area when close-hauled"
                ],
[
    "id" => 74,
    "req_node_id" => 37,
    "language_id" => 1,
    "is_translation" => 1,
    "identifier" => "Requirement",
    "text" => "for sailing yachts, the number of masts; "
],
                [
                    "id" => 75,
                    "req_node_id" => 38,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
                [
                    "id" => 76,
                    "req_node_id" => 38,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "for yachts equipped with mechanical propulsion, the number of engines;"
                ],
                [
                    "id" => 77,
                    "req_node_id" => 39,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
                [
                    "id" => 78,
                    "req_node_id" => 39,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "for yachts equipped with mechanical propulsion the type of engines;"
                ],
                [
                    "id" => 79,
                    "req_node_id" => 40,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
                [
                    "id" => 80,
                    "req_node_id" => 40,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "for yachts equipped with mechanical propulsion, the power output of the engines;"
                ],
                [
                    "id" => 83,
                    "req_node_id" => 42,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Die Rufzeichen des Jacht"
                ],
                [
                    "id" => 84,
                    "req_node_id" => 42,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "The call sign of the yacht is on the certificate."
                ],

                [
                    "id" => 73,
                    "req_node_id" => 37,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
 [
                    "id" => 87,
                    "req_node_id" => 44,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "Die oben aufgeführten Angaben zum Zertifikat weichen von den zuletzt in der App registrierten Daten ab."
                ],
                [
                    "id" => 88,
                    "req_node_id" => 44,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "Details on the certificate listed above are different to the latest data registered in the app."
                ],
*/
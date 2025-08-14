<?php

namespace Database\Seeders;

use App\Models\ReqText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqTextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ReqText::truncate();

        $requirementTexts = [
            // German (language_id = 4)
                [
                    "id" => 1,
                    "req_node_id" => 1,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Titel",
                    "text" => "Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)"
                ],
                [
                    "id" => 2,
                    "req_node_id" => 1,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Title",
                    "text" => "Ordinance on Swiss yachts at sea (Yacht Ordinance)"
                ],
                [
                    "id" => 3,
                    "req_node_id" => 2,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Section",
                    "text" => "Eintragung schweizerischer Jachten zur See\nSchweizerische Jachten"
                ],
                [
                    "id" => 4,
                    "req_node_id" => 2,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Registration of Swiss yachts at sea Swiss yachts"
                ],
                [
                    "id" => 5,
                    "req_node_id" => 3,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Schweizerische Jachten"
                ],
                [
                    "id" => 6,
                    "req_node_id" => 3,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Swiss Yachts"
                ],
                [
                    "id" => 7,
                    "req_node_id" => 4,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind."
                ],
                [
                    "id" => 8,
                    "req_node_id" => 4,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register."
                ],
                [
                    "id" => 9,
                    "req_node_id" => 5,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Einziger Registerhafen der schweizerischen Jachten ist Basel."
                ],
                [
                    "id" => 10,
                    "req_node_id" => 5,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The only port of registry for Swiss yachts is Basel."
                ],
                [
                    "id" => 11,
                    "req_node_id" => 6,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Schweizerische Jachten führen die Schweizer Flagge gemäss Artikel 3 des Seeschifffahrtsgesetzes. Das Schweizerische Seeschifffahrtsamt kann Eigentümern, die Mitglieder nautischer Vereine schweizerischen Charakters sind, gestatten, die Schweizer Flagge für Jachten mit einem Vereinsemblem zu ergänzen, sofern dadurch keine Verwechslung mit einer ausländischen Flagge entsteht."
                ],
                [
                    "id" => 12,
                    "req_node_id" => 6,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Swiss yachts fly the Swiss flag in accordance with Article 3 of the Maritime Navigation Act. The Swiss Maritime Office may permit owners who are members of nautical associations of Swiss character to supplement the Swiss flag for yachts with an association emblem, provided this does not cause confusion with a foreign flag."
                ],
                [
                    "id" => 13,
                    "req_node_id" => 7,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Schweizerisches Jachtregister "
                ],
                [
                    "id" => 14,
                    "req_node_id" => 7,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Swiss Yacht Register "
                ],
                [
                    "id" => 15,
                    "req_node_id" => 8,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Behörden"
                ],
                [
                    "id" => 16,
                    "req_node_id" => 8,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Authorities"
                ],
                [
                    "id" => 17,
                    "req_node_id" => 9,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt führt das Schweizerische Jachtregister."
                ],
                [
                    "id" => 18,
                    "req_node_id" => 9,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Swiss Maritime Office maintains the Swiss Yacht Register."
                ],
                [
                    "id" => 19,
                    "req_node_id" => 10,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Beschwerdeverfahren gegen Verfügungen des Schweizerischen Seeschifffahrtsamtes richtet sich nach den allgemeinen Bestimmungen über die Bundesrechtspflege.4"
                ],
                [
                    "id" => 20,
                    "req_node_id" => 10,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The appeal procedure against decisions of the Swiss Maritime Office is governed by the general provisions on the administration of federal justice.4"
                ],
                [
                    "id" => 21,
                    "req_node_id" => 11,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Eidgenössische Departement für auswärtige Angelegenheiten kann Ausführungsvorschriften und Weisungen für die Einrichtung und Führung des Schweizerischen Jachtregisters erlassen."
                ],
                [
                    "id" => 22,
                    "req_node_id" => 11,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Federal Department of Foreign Affairs may issue implementing regulations and instructions for the establishment and maintenance of the Swiss Yacht Register."
                ],
                [
                    "id" => 23,
                    "req_node_id" => 12,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Inhalt"
                ],
                [
                    "id" => 24,
                    "req_node_id" => 12,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Contents"
                ],
                [
                    "id" => 25,
                    "req_node_id" => 13,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Jede in das Schweizerische Jachtregister aufgenommene Jacht erhält ein besonderes Blatt und eine Ordnungsnummer."
                ],
                [
                    "id" => 26,
                    "req_node_id" => 13,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Each yacht entered in the Swiss Yacht Register receives an individual registration certificate and an identification number."
                ],
                [
                    "id" => 27,
                    "req_node_id" => 14,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Auf dem Registerblatt werden eingetragen:"
                ],
                [
                    "id" => 28,
                    "req_node_id" => 14,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The registry certificate includes the following details:"
                ],
                [
                    "id" => 29,
                    "req_node_id" => 15,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Name, Vorname, Geburtsdatum und Wohnsitz des Eigentümers oder bei juristischen Personen Firma oder Name und Sitz der juristischen Person;"
                ],
                [
                    "id" => 30,
                    "req_node_id" => 15,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Name, first name, date of birth, and residence of the owner; or, in the case of legal entities, the company name and registered office of the legal entity."
                ],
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
                    "id" => 39,
                    "req_node_id" => 20,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Name der Jacht;"
                ],
                [
                    "id" => 40,
                    "req_node_id" => 20,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Name of the yacht;"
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
                    "id" => 43,
                    "req_node_id" => 22,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Zeit und Ort des Baues und Name des Erbauers der Jacht;"
                ],
                [
                    "id" => 44,
                    "req_node_id" => 22,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Date and place of construction, and the name of the yacht’s builder."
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
                    "id" => 51,
                    "req_node_id" => 26,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Länge, Breite, Tiefgang oder Seitenhöhe und Verdrängung der Jacht;"
                ],
                [
                    "id" => 52,
                    "req_node_id" => 26,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Length, width, draft or freeboard, and displacement of the yacht;"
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
                    "id" => 63,
                    "req_node_id" => 32,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Gattung und Baustoff der Jacht;"
                ],
                [
                    "id" => 64,
                    "req_node_id" => 32,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Type and construction material of the yacht;"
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
                    "id" => 69,
                    "req_node_id" => 35,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "bei Segeljachten die Segelfläche am Wind und die Anzahl der Masten, bei Jachten mit mechanischer Antriebskraft Anzahl, Art und Leistung der Motoren;"
                ],
                [
                    "id" => 70,
                    "req_node_id" => 35,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "for sailing yachts, the sail area when close-hauled and the number of masts; for yachts equipped with mechanical propulsion, the number, type, and power output of the engines;"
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
                    "id" => 73,
                    "req_node_id" => 37,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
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
                    "id" => 81,
                    "req_node_id" => 41,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "bei Jachten, die mit Radiotelephonie ausgerüstet sind, das Rufzeichen."
                ],
                [
                    "id" => 82,
                    "req_node_id" => 41,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "for yachts equipped with radiotelephony, the call sign."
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
                    "id" => 85,
                    "req_node_id" => 43,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Jede Änderung einer eingetragenen Tatsache ist vom Eigentümer der Jacht dem Schweizerischen Seeschifffahrtsamt unverzüglich zu melden. Artikel 149 des See-schifffahrtsgesetzes findet sinngemäss Anwendung."
                ],
                [
                    "id" => 86,
                    "req_node_id" => 43,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Any change to a registered fact must be reported immediately by the owner of the yacht to the Swiss Maritime Navigation Office. Article 149 of the Maritime Navigation Act applies accordingly."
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
                [
                    "id" => 89,
                    "req_node_id" => 45,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Wirkung der Eintragung"
                ],
                [
                    "id" => 90,
                    "req_node_id" => 45,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Effect of registration"
                ],
                [
                    "id" => 91,
                    "req_node_id" => 46,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Für eingetragene Jachten gelten die Bestimmungen der Artikel 1, 4, 7, 14 Absätze 2 und 3, 15 und 16 und die weiteren in dieser Verordnung anwendbar erklärten Bestim-mungen des Seeschifffahrtsgesetzes und der Seeschifffahrtsverordnung vom 20. No-vember 19567; für die Anwendung dieser Bestimmungen sind schweizerische Jachten den schweizerischen Seeschiffen gleichgestellt.8"
                ],
                [
                    "id" => 92,
                    "req_node_id" => 46,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "For registered yachts, the provisions of Articles 1, 4, 7, 14 paragraphs 2 and 3, 15 and 16, and the other provisions of the Maritime Navigation Act and the Maritime Navigation Ordinance of 20 November 1956 declared applicable in this regulation shall apply; for the application of these provisions, Swiss yachts shall be treated the same as Swiss ships."
                ],
                [
                    "id" => 93,
                    "req_node_id" => 47,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Eintragung einer Jacht im Schweizerischen Jachtregister berührt nur ihre Staats-angehörigkeit und ist ohne Einfluss auf das Eigentum und andere dingliche Rechte an der Jacht."
                ],
                [
                    "id" => 94,
                    "req_node_id" => 47,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => " The registration of a yacht in the Swiss Yacht Register affects only its nationality and has no impact on ownership or other real rights concerning the yacht."
                ],
                [
                    "id" => 95,
                    "req_node_id" => 48,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Voraussetzungen für die Eintragung"
                ],
                [
                    "id" => 96,
                    "req_node_id" => 48,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Requirements for registration"
                ],
                [
                    "id" => 97,
                    "req_node_id" => 49,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Im Allgemeinen"
                ],
                [
                    "id" => 98,
                    "req_node_id" => 49,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => " General provisions"
                ],
                [
                    "id" => 99,
                    "req_node_id" => 50,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "In das Schweizerische Jachtregister können nur Sport- und Vergnügungsschiffe ein-getragen werden:"
                ],
                [
                    "id" => 100,
                    "req_node_id" => 50,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Only sports and pleasure vessels may be registered in the Swiss Yacht Register:"
                ],
                [
                    "id" => 101,
                    "req_node_id" => 51,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die nach ihrer Grösse, Bauart und Ausrüstung für Fahrten auf See verwendet werden können;"
                ],
                [
                    "id" => 102,
                    "req_node_id" => 51,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "which, based on their size, design, and equipment, can be used for voyages at sea;"
                ],
                [
                    "id" => 103,
                    "req_node_id" => 52,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "für welche die Bedingungen dieser Verordnung hinsichtlich Eigentümer-schaft, Haftpflichtversicherung, Namengebung und Verfahren erfüllt sind;"
                ],
                [
                    "id" => 104,
                    "req_node_id" => 52,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "for which the conditions of this regulation regarding ownership, liability insurance, naming, and procedures are fulfilled;"
                ],
                [
                    "id" => 105,
                    "req_node_id" => 53,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die in keinem ausländischen öffentlichen Register eingetragen sind."
                ],
                [
                    "id" => 106,
                    "req_node_id" => 53,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "which are not registered in any foreign public register."
                ],
                [
                    "id" => 107,
                    "req_node_id" => 54,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Eigentümerschaft"
                ],
                [
                    "id" => 108,
                    "req_node_id" => 54,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Ownership"
                ],
                [
                    "id" => 109,
                    "req_node_id" => 55,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Eigentümer einer schweizerischen Jacht müssen natürliche Personen mit Schweizer Bürgerrecht oder Wohnsitz in der Schweiz oder juristische Personen mit Sitz in der Schweiz sein."
                ],
                [
                    "id" => 110,
                    "req_node_id" => 55,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Owners of a Swiss yacht must be natural persons with Swiss citizenship or residence in Switzerland, or legal entities with their registered office in Switzerland."
                ],
                [
                    "id" => 111,
                    "req_node_id" => 56,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Juristische Personen müssen zudem ihre tatsächliche Verwaltung in der Schweiz haben und im Handelsregister eingetragen sein."
                ],
                [
                    "id" => 112,
                    "req_node_id" => 56,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Legal entities must also have their actual management in Switzerland and be registered in the commercial register."
                ],
                [
                    "id" => 113,
                    "req_node_id" => 57,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt kann verlangen, dass sich die Eigentümer über die Art der Finanzierung des Erwerbs und des Betriebs der Jacht ausweisen."
                ],
                [
                    "id" => 114,
                    "req_node_id" => 57,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Swiss Maritime Navigation Office may require owners to provide information about the financing of the acquisition and operation of the yacht."
                ],
                [
                    "id" => 115,
                    "req_node_id" => 58,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Seetüchtigkeit"
                ],
                [
                    "id" => 116,
                    "req_node_id" => 58,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Seaworthiness"
                ],
                [
                    "id" => 117,
                    "req_node_id" => 59,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Jacht muss für die Fahrt auf See geeignet, entsprechend gebaut und ausgerüstet sein. Das Schweizerische Seeschifffahrtsamt kann eine Bescheinigung über die See-tüchtigkeit durch eine Behörde oder anerkannte Organisation verlangen. Es erlässt, nach Anhören der beteiligten Kreise, Richtlinien für die Ausrüstung der Jachten, die mindestens den Anforderungen entsprechen müssen, die für Sport- und Vergnügungs-schiffe auf schweizerischen Binnengewässern vorgeschrieben sind."
                ],
                [
                    "id" => 118,
                    "req_node_id" => 59,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The yacht must be suitable for voyages at sea, properly constructed, and equipped accordingly. The Swiss Maritime Navigation Office may require a certificate of seaworthiness issued by an authority or recognized organization. After consulting the parties involved, it issues guidelines for the equipment of yachts, which must at least meet the requirements prescribed for sports and pleasure vessels on Swiss inland waters."
                ],
                [
                    "id" => 119,
                    "req_node_id" => 60,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Für das Erstellen und Betreiben von Fernmeldeanlagen gelten die Vorschriften des Fernmelderechts."
                ],
                [
                    "id" => 120,
                    "req_node_id" => 60,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The provisions of telecommunications law apply to the installation and operation of radio communication systems."
                ],
                [
                    "id" => 121,
                    "req_node_id" => 61,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Haftpflichtversicherung"
                ],
                [
                    "id" => 122,
                    "req_node_id" => 61,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Third-party liability insurance"
                ],
                [
                    "id" => 123,
                    "req_node_id" => 62,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Eigentümer einer schweizerischen Jacht hat bei einer von der Eidgenössischen Finanzmarktaufsicht zum Geschäftsbetrieb in der Schweiz zugelassenen Versiche-rungsgesellschaft eine Haftpflichtversicherung für seine Jacht abzuschliessen und auf-rechtzuerhalten, die seine Haftung aus der Führung und dem Betrieb der Jacht deckt.14"
                ],
                [
                    "id" => 124,
                    "req_node_id" => 62,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The owner of a Swiss-registered yacht shall conclude and maintain a liability insurance policy with an insurance company authorized by the Swiss Financial Market Supervisory Authority (FINMA) to operate in Switzerland. This insurance must cover liability arising from the operation and navigation of the yacht."
                ],
                [
                    "id" => 125,
                    "req_node_id" => 63,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "1bis Er kann beantragen, dass der Versicherungsschutz durch eine Versicherungsge-sellschaft mit Sitz im Ausland ausnahmsweise vom Schweizerischen Seeschifffahrts-amt als gleichwertig anerkannt wird, wenn:"
                ],
                [
                    "id" => 126,
                    "req_node_id" => 63,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "1bis The owner may apply to have liability coverage provided by a foreign insurance company exceptionally recognized as equivalent by the Swiss Maritime Navigation Office, provided that:"
                ],
                [
                    "id" => 127,
                    "req_node_id" => 64,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die von der Eidgenössischen Finanzmarktaufsicht zum Geschäftsbetrieb in der Schweiz zugelassenen Versicherungsgesellschaften den erforderlichen Schutz nicht anbieten;"
                ],
                [
                    "id" => 128,
                    "req_node_id" => 64,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "the insurance companies authorized by the Swiss Financial Market Supervisory Authority (FINMA) to operate in Switzerland do not offer the required coverage;"
                ],
                [
                    "id" => 129,
                    "req_node_id" => 65,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "für die Jacht bereits ein genügender Versicherungsschutz in einem der Anrai-nerstaaten an ein Grenzgewässer besteht (Bodensee, Langensee, Genfersee)"
                ],
                [
                    "id" => 130,
                    "req_node_id" => 65,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "sufficient insurance coverage for the yacht already exists in one of the riparian states bordering a frontier water body (Lake Constance, Lake Maggiore, Lake Geneva)"
                ],
                [
                    "id" => 131,
                    "req_node_id" => 66,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Versicherung hat die Haftpflicht des Eigentümers und des Schiffsführers sowie der Personen, für die der Eigentümer verantwortlich ist, zu decken."
                ],
                [
                    "id" => 132,
                    "req_node_id" => 66,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The insurance must cover the liability of the owner and the ship’s operator, as well as the persons for whom the owner is responsible."
                ],
                [
                    "id" => 133,
                    "req_node_id" => 67,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Von der Versicherung können ausgeschlossen werden:"
                ],
                [
                    "id" => 134,
                    "req_node_id" => 67,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The following can be excluded from the insurance:"
                ],
                [
                    "id" => 135,
                    "req_node_id" => 68,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Ansprüche des Eigentümers gegen die Personen, für die er verantwortlich ist;"
                ],
                [
                    "id" => 136,
                    "req_node_id" => 68,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Claims of the owner against the persons for whom he is responsible;"
                ],
                [
                    "id" => 137,
                    "req_node_id" => 69,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Ansprüche des Ehegatten, der Blutsverwandten in auf- und absteigender Linie und der im gemeinsamen Haushalt lebenden Geschwister des Eigentümers und des Schiffsführers."
                ],
                [
                    "id" => 138,
                    "req_node_id" => 69,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Claims of the spouse, the blood relatives in ascending and descending line, and the siblings living in the same household of the owner and the ship’s operator."
                ],
                [
                    "id" => 139,
                    "req_node_id" => 70,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Versicherung muss die Ersatzrechte der Geschädigten mindestens bis zu folgen-den Beträgen decken:"
                ],
                [
                    "id" => 140,
                    "req_node_id" => 70,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The insurance must cover the injured parties’ rights to compensation at least up to the following amounts:"
                ],
                [
                    "id" => 141,
                    "req_node_id" => 71,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "soweit eine gesetzliche Begrenzung der Haftung besteht, bis zu dieser Haftungsgrenze;"
                ],
                [
                    "id" => 142,
                    "req_node_id" => 71,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "Where a legal limitation of liability exists, up to this liability limit;"
                ],
                [
                    "id" => 143,
                    "req_node_id" => 72,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "in den übrigen Fällen: 5 Millionen Franken je Unfallereignis für Personen- und Sachschäden zusammen."
                ],
                [
                    "id" => 144,
                    "req_node_id" => 72,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "In all other cases: 5 million Swiss francs per accident for both personal injury and property damage combined."
                ],
                [
                    "id" => 145,
                    "req_node_id" => 73,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Name der Jacht"
                ],
                [
                    "id" => 146,
                    "req_node_id" => 73,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Name of the yacht"
                ],
                [
                    "id" => 147,
                    "req_node_id" => 74,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Jede schweizerische Jacht trägt einen Namen, der in üblicher Form sichtbar an der Jacht anzubringen ist."
                ],
                [
                    "id" => 148,
                    "req_node_id" => 74,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "Every Swiss yacht shall have a name that is visibly displayed on the yacht in the customary manner."
                ],
                [
                    "id" => 149,
                    "req_node_id" => 75,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Name einer Jacht hat sich von den Namen schweizerischer Seeschiffe und ande-ren Jachten deutlich zu unterscheiden, sofern es sich nicht um Schiffe des gleichen Eigentümers handelt."
                ],
                [
                    "id" => 150,
                    "req_node_id" => 75,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The name of a yacht must be clearly distinguishable from the names of Swiss seagoing vessels and other yachts, unless they belong to the same owner."
                ],
                [
                    "id" => 151,
                    "req_node_id" => 76,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Name des Registerhafens ist an der Jacht in einer der drei schweizerischen Amts-sprachen (Basel, Bâle, Basilea) anzubringen."
                ],
                [
                    "id" => 152,
                    "req_node_id" => 76,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The name of the port of registry must be displayed on the yacht in one of the three official Swiss languages (Basel, Bâle, Basilea)."
                ],
                [
                    "id" => 153,
                    "req_node_id" => 77,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Verfahren"
                ],
                [
                    "id" => 154,
                    "req_node_id" => 77,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Procedure"
                ],
                [
                    "id" => 155,
                    "req_node_id" => 78,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Eintragung einer Jacht im Schweizerischen Jachtregister erfolgt auf schriftlichen Antrag des Eigentümers gegen Bezahlung der Gebühren."
                ],
                [
                    "id" => 156,
                    "req_node_id" => 78,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The registration of a yacht in the Swiss Yacht Register takes place upon written application by the owner against payment of the fees."
                ],
                [
                    "id" => 157,
                    "req_node_id" => 79,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Antrag muss die Angaben nach Artikel 3 enthalten."
                ],
                [
                    "id" => 158,
                    "req_node_id" => 79,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The application must contain the information referred to in Article 3."
                ],
                [
                    "id" => 159,
                    "req_node_id" => 80,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Anmeldung sind beizulegen:"
                ],
                [
                    "id" => 160,
                    "req_node_id" => 80,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The following must be enclosed with the registration:"
                ],
                [
                    "id" => 161,
                    "req_node_id" => 81,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "für natürliche Personen: der Heimatschein oder Reisepass des Eigentümers;"
                ],
                [
                    "id" => 162,
                    "req_node_id" => 81,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "for natural persons: the owner’s certificate of origin or passport;"
                ],
                [
                    "id" => 163,
                    "req_node_id" => 82,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "für juristische Personen: der Handelsregisterauszug;"
                ],
                [
                    "id" => 164,
                    "req_node_id" => 82,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "for legal entities: the extract from the commercial register;"
                ],
                [
                    "id" => 165,
                    "req_node_id" => 83,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "der Eigentumsnachweis;"
                ],
                [
                    "id" => 166,
                    "req_node_id" => 83,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 167,
                    "req_node_id" => 84,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "der Nachweis, dass die Jacht, falls sie bereits in einem ausländischen öffentlichen Register eingetragen war, dort gestrichen ist oder dass die Streichung im Zeitpunkt der Eintragung in das Schweizerische Jachtregister erfolgen wird;"
                ],
                [
                    "id" => 168,
                    "req_node_id" => 84,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 169,
                    "req_node_id" => 85,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die schriftliche Erklärung des Eigentümers, dass er die Eintragung der Jacht in einem ausländischen öffentlichen Register weder beantragt hat noch beantra-gen wird;"
                ],
                [
                    "id" => 170,
                    "req_node_id" => 85,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 171,
                    "req_node_id" => 86,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die schriftliche Erklärung des Eigentümers, dass er die Jacht gemäss Artikel 7 dieser Verordnung ausgerüstet hat und dass diese Ausrüstung in tadellosem Zustand erhalten bleibt;"
                ],
                [
                    "id" => 172,
                    "req_node_id" => 86,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 173,
                    "req_node_id" => 87,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die Bescheinigung der Versicherungsgesellschaft über den Abschluss der er-forderlichen Haftpflichtversicherung;"
                ],
                [
                    "id" => 174,
                    "req_node_id" => 87,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 175,
                    "req_node_id" => 88,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die Erklärung gemäss Artikel 6 Absatz 4 dieser Verordnung."
                ],
                [
                    "id" => 176,
                    "req_node_id" => 88,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 177,
                    "req_node_id" => 89,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Schweizerischer Flaggenschein"
                ],
                [
                    "id" => 178,
                    "req_node_id" => 89,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 179,
                    "req_node_id" => 90,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Ausstellung und Inhalt"
                ],
                [
                    "id" => 180,
                    "req_node_id" => 90,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 181,
                    "req_node_id" => 91,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Nach der Eintragung einer Jacht im Schweizerischen Jachtregister stellt das Schwei-zerische Seeschifffahrtsamt dem Eigentümer der Jacht einen schweizerischen Flag-genschein aus, dessen Form und Inhalt es bestimmt."
                ],
                [
                    "id" => 182,
                    "req_node_id" => 91,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 183,
                    "req_node_id" => 92,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Flaggenschein, der ständig an Bord der Jacht mitzuführen ist, beurkundet, dass die Jacht zur Führung der Schweizer Flagge berechtigt und verpflichtet ist."
                ],
                [
                    "id" => 184,
                    "req_node_id" => 92,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 185,
                    "req_node_id" => 93,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Flaggenschein dient zur Kennzeichnung der Jacht und enthält die Angaben nach Artikel 3, den Registerhafen und gegebenenfalls die Ermächtigung nach Artikel 1 Ab-satz 3 dieser Verordnung."
                ],
                [
                    "id" => 186,
                    "req_node_id" => 93,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 187,
                    "req_node_id" => 94,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Gültigkeitsdauer"
                ],
                [
                    "id" => 188,
                    "req_node_id" => 94,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 189,
                    "req_node_id" => 95,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Gültigkeitsdauer des Flaggenscheines beträgt fünf Jahre.18"
                ],
                [
                    "id" => 190,
                    "req_node_id" => 95,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 191,
                    "req_node_id" => 96,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Solange die Bedingungen für die Eintragung einer Jacht im Schweizerischen Jacht-register erfüllt sind, wird der Flaggenschein je nach den Umständen verlängert, geän-dert oder ersetzt. Die Bestimmungen der Absätze 2, 3 (Satz 1) und 4 des Artikels 43 des Seeschifffahrtsgesetzes finden entsprechende Anwendung."
                ],
                [
                    "id" => 192,
                    "req_node_id" => 96,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 193,
                    "req_node_id" => 97,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Flaggenschein verliert seine Gültigkeit und ist unverzüglich dem Schweizeri-schen Seeschifffahrtsamt oder dem nächsten schweizerischen Konsulat zurückzuge-ben, wenn die Jacht im Schweizerischen Jachtregister gestrichen wird. Artikel 147 des Seeschifffahrtsgesetzes findet Anwendung."
                ],
                [
                    "id" => 194,
                    "req_node_id" => 97,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 195,
                    "req_node_id" => 98,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Schweizerische Flaggenbestätigung 19"
                ],
                [
                    "id" => 196,
                    "req_node_id" => 98,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 197,
                    "req_node_id" => 99,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "nan"
                ],
                [
                    "id" => 198,
                    "req_node_id" => 99,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 199,
                    "req_node_id" => 100,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Schweizerische Flaggenbestätigung beurkundet, dass ein nicht seetüchtiges Boot zur Führung der Schweizer Flagge berechtigt und verpflichtet ist."
                ],
                [
                    "id" => 200,
                    "req_node_id" => 100,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Swiss Flag Certificate certifies that a non-seaworthy boat is entitled and obliged to fly the Swiss flag."
                ],
                [
                    "id" => 201,
                    "req_node_id" => 101,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt stellt auf Antrag des Bootseigentümers eine Flaggenbestätigung aus, wenn:"
                ],
                [
                    "id" => 202,
                    "req_node_id" => 101,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Swiss Maritime Office will issue a flag certificate upon request from the boat owner if:"
                ],
                [
                    "id" => 203,
                    "req_node_id" => 102,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "der Eigentümer die Vorschriften über die Staatsangehörigkeit erfüllt;"
                ],
                [
                    "id" => 204,
                    "req_node_id" => 102,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 205,
                    "req_node_id" => 103,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "das Boot die Voraussetzungen für die Eintragung ins Schweizerische Jachtre-gister nicht erfüllt; und"
                ],
                [
                    "id" => 206,
                    "req_node_id" => 103,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 207,
                    "req_node_id" => 104,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "das Boot:"
                ],
                [
                    "id" => 208,
                    "req_node_id" => 104,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 209,
                    "req_node_id" => 105,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "nach den Vorschriften des Bundesgesetzes vom 3. Oktober 1975 (21) über die Binnenschifffahrt in einem Register in der Schweiz eingetragen ist und einen gültigen Schiffsausweis besitzt, oder"
                ],
                [
                    "id" => 210,
                    "req_node_id" => 105,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 211,
                    "req_node_id" => 106,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "sich dauernd im Ausland befindet und ein geeignetes Sicherheitszeugnis besitzt."
                ],
                [
                    "id" => 212,
                    "req_node_id" => 106,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 213,
                    "req_node_id" => 107,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "Die Vorschriften über die Jachten sind auf die Boote mit Flaggenbestätigung sinn-gemäss anwendbar."
                ],
                [
                    "id" => 214,
                    "req_node_id" => 107,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 215,
                    "req_node_id" => 108,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Streichung des Schiffes"
                ],
                [
                    "id" => 216,
                    "req_node_id" => 108,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Cancellation of ships"
                ],
                [
                    "id" => 217,
                    "req_node_id" => 109,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Im Einzelfalle"
                ],
                [
                    "id" => 218,
                    "req_node_id" => 109,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "In individual cases"
                ],
                [
                    "id" => 219,
                    "req_node_id" => 110,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Jacht wird auf Antrag des Eigentümers im Schweizerischen Jachtregister gestri-\nchen. Der Eigentümer hat die Streichung unverzüglich zu beantragen und den Flaggenschein zurückzugeben, wenn er die Jacht veräussert, wenn sie seiner Verfü-\ngungsgewalt dauernd entzogen wird oder wenn sie dauernd seeuntüchtig wird. (22)"
                ],
                [
                    "id" => 220,
                    "req_node_id" => 110,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 221,
                    "req_node_id" => 111,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt verfügt die Streichung einer Jacht im Schweizerischen Jachtregister, wenn:"
                ],
                [
                    "id" => 222,
                    "req_node_id" => 111,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 223,
                    "req_node_id" => 112,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die Voraussetzungen für die Eintragung nicht mehr gegeben sind;"
                ],
                [
                    "id" => 224,
                    "req_node_id" => 112,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 225,
                    "req_node_id" => 113,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "es sich herausstellt, dass der Eigentümer unwahre Angaben gemacht oder we-sentliche Tatsachen verschwiegen hat;"
                ],
                [
                    "id" => 226,
                    "req_node_id" => 113,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 227,
                    "req_node_id" => 114,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "der Eigentümer die Streichung in den Fällen von Absatz 1 nicht beantragt hat."
                ],
                [
                    "id" => 228,
                    "req_node_id" => 114,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 229,
                    "req_node_id" => 115,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Es kann ferner die Streichung verfügen, wenn:"
                ],
                [
                    "id" => 230,
                    "req_node_id" => 115,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 231,
                    "req_node_id" => 116,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "die Änderung einer meldepflichtigen Tatsache nicht gemeldet worden ist;"
                ],
                [
                    "id" => 232,
                    "req_node_id" => 116,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 233,
                    "req_node_id" => 117,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => null,
                    "text" => "der Eigentümer oder der Schiffsführer Vorschriften dieser Verordnung oder der als anwendbar erklärten Bestimmungen des Seeschifffahrtsgesetzes oder der Seeschifffahrtsverordnung vom 20. November 195623 wiederholt oder gröblich verletzt hat oder wenn eine Handlung, die das schweizerische Lan-desinteresse verletzt, begangen worden ist."
                ],
                [
                    "id" => 234,
                    "req_node_id" => 117,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => null,
                    "text" => "nan"
                ],
                [
                    "id" => 235,
                    "req_node_id" => 118,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Infolge ausserordentlicher Massnahmen"
                ],
                [
                    "id" => 236,
                    "req_node_id" => 118,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 237,
                    "req_node_id" => 119,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Artikel 6 Absatz 1 Buchstabe a und 145 Absatz 2 des Seeschifffahrtsgesetzes fin-den auf schweizerische Jachten Anwendung. Abgesehen von Massnahmen im Sinne von Artikel 6 Absatz 2 kann der Bundesrat auch das Schweizerische Jachtregister schliessen und die Streichung der eingetragenen Jachten anordnen."
                ],
                [
                    "id" => 238,
                    "req_node_id" => 119,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 239,
                    "req_node_id" => 120,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Der Betrieb schweizerischer Jachten zur See"
                ],
                [
                    "id" => 240,
                    "req_node_id" => 120,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 241,
                    "req_node_id" => 121,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Der Eigentümer"
                ],
                [
                    "id" => 242,
                    "req_node_id" => 121,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "The Owner"
                ],
                [
                    "id" => 243,
                    "req_node_id" => 122,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Haftung"
                ],
                [
                    "id" => 244,
                    "req_node_id" => 122,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 245,
                    "req_node_id" => 123,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Eigentümer einer schweizerischen Jacht ist gleichzeitig ihr Reeder im Sinne des Seeschifffahrtsgesetzes, und wo die anwendbar erklärten Bestimmungen des See-schifffahrtsgesetzes vom Reeder sprechen, gelten sie auch sinngemäss für den Eigen-tümer einer Jacht."
                ],
                [
                    "id" => 246,
                    "req_node_id" => 123,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 247,
                    "req_node_id" => 124,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Eigentümer einer schweizerischen Jacht haftet gemäss den Bestimmungen der Artikel 48, 49 und 121 des Seeschifffahrtsgesetzes und den Artikeln 41 ff. des Obli-gationenrechts24, jedoch ist für die Berechnung des Höchstbetrages seiner Haftung in jedem Fall ein Raumgehalt von mindestens 300 Bruttoregistertonnen zugrundezule-gen. Für das Verfahren zur Beschränkung der Haftung finden die Artikel 45–62 und 70–72 der Seeschifffahrtsverordnung vom 20. November 195625 Anwendung."
                ],
                [
                    "id" => 248,
                    "req_node_id" => 124,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 249,
                    "req_node_id" => 125,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Betrieb und Führung des Schiffes"
                ],
                [
                    "id" => 250,
                    "req_node_id" => 125,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 251,
                    "req_node_id" => 126,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Eigentümer einer schweizerischen Jacht hat sie entweder selber zu führen oder die Führung einem Schiffsführer anzuvertrauen. Insbesondere hat ein Verein einen verantwortlichen Schiffsführer zu bezeichnen. Die Bezeichnung eines Ausländers als Schiffsführer ist nur zulässig, wenn dies keiner Umgehung der Vorschriften über die Staatsangehörigkeit gleichkommt."
                ],
                [
                    "id" => 252,
                    "req_node_id" => 126,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 253,
                    "req_node_id" => 127,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die den Kapitän eines Seeschiffes betreffenden Bestimmungen des Seeschifffahrts-gesetzes, die auf schweizerische Jachten Anwendung finden, gelten für deren Schiffs-führer und für den Eigentümer, wenn dieser das Schiff selber führt oder keinen Schiffs-führer bezeichnet hat."
                ],
                [
                    "id" => 254,
                    "req_node_id" => 127,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 255,
                    "req_node_id" => 128,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Bestimmungen der von der Schweiz ratifizierten oder als anwendbar erklärten internationalen Übereinkommen, Regeln und Gebräuche der Seeschifffahrt gelten für die Führung und den Betrieb einer schweizerischen Jacht, soweit sie auch auf solche Schiffe Anwendung finden."
                ],
                [
                    "id" => 256,
                    "req_node_id" => 128,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 257,
                    "req_node_id" => 129,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Artikel 9–11c der Seeschifffahrtsverordnung vom 20. November 195626 gelten auch für die Führung und den Betrieb einer schweizerischen Jacht; für die Anwendung dieser Bestimmungen sind schweizerische Jachten den schweizerischen Seeschiffen gleichgestellt. (27)"
                ],
                [
                    "id" => 258,
                    "req_node_id" => 129,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 259,
                    "req_node_id" => 130,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Beförderung gegen Entgelt"
                ],
                [
                    "id" => 260,
                    "req_node_id" => 130,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 261,
                    "req_node_id" => 131,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der gewerbsmässige Transport von Personen oder Gütern auf schweizerischen Jach-ten ist untersagt."
                ],
                [
                    "id" => 262,
                    "req_node_id" => 131,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 263,
                    "req_node_id" => 132,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Benützung durch Dritte"
                ],
                [
                    "id" => 264,
                    "req_node_id" => 132,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 265,
                    "req_node_id" => 133,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Eine schweizerische Jacht kann Dritten ausnahmsweise zur Benützung überlassen werden, sofern dies keiner Umgehung der Vorschriften über die Staatsangehörigkeit des Eigentümers gleichkommt. Das gewerbsmässige Überlassen ist verboten.29"
                ],
                [
                    "id" => 266,
                    "req_node_id" => 133,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 267,
                    "req_node_id" => 134,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Der Eigentümer bleibt für den Betrieb der Jacht verantwortlich. Er haftet nach den Bestimmungen des Seeschifffahrtsgesetzes und dieser Verordnung."
                ],
                [
                    "id" => 268,
                    "req_node_id" => 134,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 269,
                    "req_node_id" => 135,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Der Schiffsführer"
                ],
                [
                    "id" => 270,
                    "req_node_id" => 135,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 271,
                    "req_node_id" => 136,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Fähigkeitsausweis"
                ],
                [
                    "id" => 272,
                    "req_node_id" => 136,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 273,
                    "req_node_id" => 137,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Jeder Schiffsführer einer schweizerischen Jacht bedarf für deren Führung eines Fä-higkeitsausweises."
                ],
                [
                    "id" => 274,
                    "req_node_id" => 137,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 275,
                    "req_node_id" => 138,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Prüfung muss vor einer vom Schweizerischen Seeschifffahrtsamt als Prüfungs-stelle anerkannten nautischen Vereinigung oder Seefahrtsschule abgelegt werden.30"
                ],
                [
                    "id" => 276,
                    "req_node_id" => 138,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => " The examination must be taken before a nautical association or nautical school recognized as an examination body by the Swiss Maritime Office.30"
                ],
                [
                    "id" => 277,
                    "req_node_id" => 139,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Efordnis",
                    "text" => "nan"
                ],
                [
                    "id" => 278,
                    "req_node_id" => 139,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Requirement",
                    "text" => "School issuing aqualification is on the list provided by the schiffamt"
                ],
                [
                    "id" => 279,
                    "req_node_id" => 140,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt regelt die Prüfung der Schiffsführer sowie die Anerkennung der Prüfungsstellen.31"
                ],
                [
                    "id" => 280,
                    "req_node_id" => 140,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The Swiss Maritime Navigation Office regulates the examination of skippers and the recognition of examination bodies.31"
                ],
                [
                    "id" => 281,
                    "req_node_id" => 141,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Ausstellung des Fähigkeitsausweises erfolgt nach bestandener Prüfung durch die\nPrüfungsstelle. Eine Prüfungsstelle hat die Prüfungen für Mitglieder und Nichtmitglie-\nder ohne Unterschied durchzuführen\n.32"
                ],
                [
                    "id" => 282,
                    "req_node_id" => 141,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The certificate of competence is issued by the examination body after passing the examination. An examination body must conduct the examinations for members and non-members without discrimination.\n32"
                ],
                [
                    "id" => 283,
                    "req_node_id" => 142,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Rechte und Pflichten des Schiffsführers"
                ],
                [
                    "id" => 284,
                    "req_node_id" => 142,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Rights and obligations of the skipper"
                ],
                [
                    "id" => 285,
                    "req_node_id" => 143,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Anwendbare Bestimmungen"
                ],
                [
                    "id" => 286,
                    "req_node_id" => 143,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Applicable provisions"
                ],
                [
                    "id" => 287,
                    "req_node_id" => 144,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Die Bestimmungen der Artikel 51 Absätze 1 und 2, 52, 53, 54 Absatz 1, 55 Absätze 1 und 3, 58, 71, 119 Absatz 1, 124a und 151a des Seeschifffahrtsgesetzes finden ent-sprechende Anwendung auf den Schiffsführer einer schweizerischen Jacht.33"
                ],
                [
                    "id" => 288,
                    "req_node_id" => 144,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "The provisions of Articles 51 paragraphs 1 and 2, 52, 53, 54 paragraph 1, 55 paragraphs 1 and 3, 58, 71, 119 paragraph 1, 124a and 151a of the Maritime Navigation Act shall apply mutatis mutandis to the skipper of a Swiss yacht.33"
                ],
                [
                    "id" => 289,
                    "req_node_id" => 145,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Das Schweizerische Seeschifffahrtsamt bestimmt entsprechend der Art, Grösse und Bauart einer Jacht die Schiffspapiere, die ausser dem Flaggenschein an Bord mitzu-führen sind und deren Führung der Schiffsführer zu besorgen hat."
                ],
                [
                    "id" => 290,
                    "req_node_id" => 145,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 291,
                    "req_node_id" => 146,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Schiffsbesatzung"
                ],
                [
                    "id" => 292,
                    "req_node_id" => 146,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "Ship's crew"
                ],
                [
                    "id" => 293,
                    "req_node_id" => 147,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "nan"
                ],
                [
                    "id" => 294,
                    "req_node_id" => 147,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 295,
                    "req_node_id" => 148,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Wenn der Eigentümer einer schweizerischen Jacht für deren Führung einen Schiffs-führer, Schiffsoffiziere oder Seeleute anheuert, die in einem Dienstverhältnis zu ihm stehen, so finden die Bestimmungen der Artikel 82–86 und 162 des Seeschifffahrtsge-setzes und die Artikel 16, 33, 34, 41 Absatz 1, 42 Absatz 2 und 43 der Seeschifffahrts-verordnung vom 20. November 195634 entsprechende Anwendung. Im übrigen sind die Bestimmungen des Obligationenrechts35 über den Arbeitsvertrag entsprechend an-zuwenden."
                ],
                [
                    "id" => 296,
                    "req_node_id" => 148,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 297,
                    "req_node_id" => 149,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Für Jachten mit 300 oder mehr Bruttoregistertonnen gelten sämtliche arbeitsrechtli-chen Bestimmungen des Seeschifffahrtsgesetzes und der Seeschifffahrtsverordnung vom 20. November 1956."
                ],
                [
                    "id" => 298,
                    "req_node_id" => 149,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 299,
                    "req_node_id" => 150,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Footnote 36"
                ],
                [
                    "id" => 300,
                    "req_node_id" => 150,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Footnote 36"
                ],
                [
                    "id" => 301,
                    "req_node_id" => 151,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "Footnote 36"
                ],
                [
                    "id" => 302,
                    "req_node_id" => 151,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "Footnote 36"
                ],
                [
                    "id" => 303,
                    "req_node_id" => 152,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Abschnitt",
                    "text" => "Schlussbestimmung"
                ],
                [
                    "id" => 304,
                    "req_node_id" => 152,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Section",
                    "text" => "nan"
                ],
                [
                    "id" => 305,
                    "req_node_id" => 153,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Artikel",
                    "text" => "nan"
                ],
                [
                    "id" => 306,
                    "req_node_id" => 153,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Article",
                    "text" => "nan"
                ],
                [
                    "id" => 307,
                    "req_node_id" => 154,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Diese Verordnung tritt am 1. April 1971 in Kraft."
                ],
                [
                    "id" => 308,
                    "req_node_id" => 154,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],
                [
                    "id" => 309,
                    "req_node_id" => 155,
                    "language_id" => 4,
                    "is_translation" => null,
                    "identifier" => "Klausel",
                    "text" => "Auf den gleichen Zeitpunkt tritt Artikel 143 Absatz 3 des Bundesgesetzes vom 14. Dezember 1965 über die Seeschifffahrt unter Schweizer Flagge in Kraft."
                ],
                [
                    "id" => 310,
                    "req_node_id" => 155,
                    "language_id" => 1,
                    "is_translation" => 1,
                    "identifier" => "Clause",
                    "text" => "nan"
                ],

            ];

        foreach ($requirementTexts as $key => $requirementText) {
            ReqText::create($requirementText);

        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\ReqSpecNodeText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReqSpecNodeTextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ReqSpecNodeText::truncate();

        $requirementTexts = [
            // German (language_id = 4)
            ['id' => 1, 'node_id' => 1, 'language_id' => 4, 'source_id' => null, 'text' => 'Verordnung über die schweizerischen Jachten zur See (Jachtenverordnung)'],
            ['id' => 2, 'node_id' => 1, 'language_id' => 1, 'source_id' => 1, 'text' => 'Ordinance on Swiss yachts at sea (Yacht Ordinance)'],
            ['id' => 3, 'node_id' => 2, 'language_id' => 4, 'source_id' => null, 'text' => 'Eintragung schweizerischer Jachten zur See Schweizerische Jachten'],
            ['id' => 4, 'node_id' => 2, 'language_id' => 1, 'source_id' => 3, 'text' => 'Registration of Swiss yachts at sea Swiss yachts'],
            ['id' => 5, 'node_id' => 3, 'language_id' => 4, 'source_id' => null, 'text' => 'Schweizerische Jachten'],
            ['id' => 6, 'node_id' => 3, 'language_id' => 1, 'source_id' => 5, 'text' => 'Swiss Yachts'],
            ['id' => 7, 'node_id' => 4, 'language_id' => 4, 'source_id' => null, 'text' => 'Schweizerische Jachten zur See sind Sport- und Vergnügungsschiffe, die im Schweizerischen Jachtregister eingetragen sind.'],
            ['id' => 8, 'node_id' => 4, 'language_id' => 1, 'source_id' => 7, 'text' => 'Swiss yachts at sea are sports and pleasure vessels registered in the Swiss Yacht Register.'],
            ['id' => 9, 'node_id' => 5, 'language_id' => 4, 'source_id' => null, 'text' => 'Einziger Registerhafen der schweizerischen Jachten ist Basel.'],
            ['id' => 10, 'node_id' => 5, 'language_id' => 1, 'source_id' => 9, 'text' => 'The only port of registry for Swiss yachts is Basel.'],
            ['id' => 11, 'node_id' => 6, 'language_id' => 4, 'source_id' => null, 'text' => 'Schweizerische Jachten führen die Schweizer Flagge gemäss Artikel 3 des Seeschifffahrtsgesetzes. Das Schweizerische Seeschifffahrtsamt kann Eigentümern, die Mitglieder nautischer Vereine schweizerischen Charakters sind, gestatten, die Schweizer Flagge für Jachten mit einem Vereinsemblem zu ergänzen, sofern dadurch keine Verwechslung mit einer ausländischen Flagge entsteht.'],
            ['id' => 12, 'node_id' => 6, 'language_id' => 1, 'source_id' => 11, 'text' => 'Swiss yachts fly the Swiss flag in accordance with Article 3 of the Maritime Navigation Act. The Swiss Maritime Office may permit owners who are members of nautical associations of Swiss character to supplement the Swiss flag for yachts with an association emblem, provided this does not cause confusion with a foreign flag.'],
            ['id' => 13, 'node_id' => 7, 'language_id' => 4, 'source_id' => null, 'text' => 'Schweizerisches Jachtregister'],
            ['id' => 14, 'node_id' => 7, 'language_id' => 1, 'source_id' => 13, 'text' => 'Swiss Yacht Register'],
            ['id' => 15, 'node_id' => 8, 'language_id' => 4, 'source_id' => null, 'text' => 'Behörden'],
            ['id' => 16, 'node_id' => 8, 'language_id' => 1, 'source_id' => 15, 'text' => 'Authorities'],
            ['id' => 17, 'node_id' => 9, 'language_id' => 4, 'source_id' => null, 'text' => 'Das Schweizerische Seeschifffahrtsamt führt das Schweizerische Jachtregister.'],
            ['id' => 18, 'node_id' => 9, 'language_id' => 1, 'source_id' => 17, 'text' => 'The Swiss Maritime Office maintains the Swiss Yacht Register.'],
            ['id' => 19, 'node_id' => 10, 'language_id' => 4, 'source_id' => null, 'text' => 'Das Beschwerdeverfahren gegen Verfügungen des Schweizerischen Seeschifffahrtsamtes richtet sich nach den allgemeinen Bestimmungen über die Bundesrechtspflege.'],
            ['id' => 20, 'node_id' => 10, 'language_id' => 1, 'source_id' => 19, 'text' => 'The appeal procedure against decisions of the Swiss Maritime Office is governed by the general provisions on the administration of federal justice.'],
            ['id' => 21, 'node_id' => 11, 'language_id' => 4, 'source_id' => null, 'text' => 'Das Eidgenössische Departement für auswärtige Angelegenheiten kann Ausführungsvorschriften und Weisungen für die Einrichtung und Führung des Schweizerischen Jachtregisters erlassen.'],
            ['id' => 22, 'node_id' => 11, 'language_id' => 1, 'source_id' => 21, 'text' => 'The Federal Department of Foreign Affairs may issue implementing regulations and instructions for the establishment and maintenance of the Swiss Yacht Register.'],
            ['id' => 23, 'node_id' => 12, 'language_id' => 4, 'source_id' => null, 'text' => 'Inhalt'],
            ['id' => 24, 'node_id' => 12, 'language_id' => 1, 'source_id' => 23, 'text' => 'Contents'],
            ['id' => 25, 'node_id' => 13, 'language_id' => 4, 'source_id' => null, 'text' => 'Jede in das Schweizerische Jachtregister aufgenommene Jacht erhält ein besonderes Blatt und eine Ordnungsnummer.'],
            ['id' => 26, 'node_id' => 13, 'language_id' => 1, 'source_id' => 25, 'text' => 'Each yacht entered in the Swiss Yacht Register receives an individual registration certificate and an identification number.'],
            ['id' => 27, 'node_id' => 14, 'language_id' => 4, 'source_id' => null, 'text' => 'Auf dem Registerblatt werden eingetragen:'],
            ['id' => 28, 'node_id' => 14, 'language_id' => 1, 'source_id' => 27, 'text' => 'The registry certificate includes the following details:'],
            ['id' => 29, 'node_id' => 15, 'language_id' => 4, 'source_id' => null, 'text' => 'Name, Vorname, Geburtsdatum und Wohnsitz des Eigentümers oder bei juristischen Personen Firma oder Name und Sitz der juristischen Person;'],
            ['id' => 30, 'node_id' => 15, 'language_id' => 1, 'source_id' => 29, 'text' => 'Name, first name, date of birth, and residence of the owner; or, in the case of legal entities, the company name and registered office of the legal entity.'],
            ['id' => 31, 'node_id' => 16, 'language_id' => 4, 'source_id' => null, 'text' => 'Name der Jacht;'],
            ['id' => 32, 'node_id' => 16, 'language_id' => 1, 'source_id' => 31, 'text' => 'Name of the yacht;'],
            ['id' => 33, 'node_id' => 17, 'language_id' => 4, 'source_id' => null, 'text' => 'Zeit und Ort des Baues und Name des Erbauers der Jacht;'],
            ['id' => 34, 'node_id' => 17, 'language_id' => 1, 'source_id' => 33, 'text' => 'Date and place of construction, and the name of the yacht’s builder.'],
            ['id' => 35, 'node_id' => 18, 'language_id' => 4, 'source_id' => null, 'text' => 'Länge, Breite, Tiefgang oder Seitenhöhe und Verdrängung der Jacht;'],
            ['id' => 36, 'node_id' => 18, 'language_id' => 1, 'source_id' => 35, 'text' => 'Length, width, draft or freeboard, and displacement of the yacht;'],
            ['id' => 37, 'node_id' => 19, 'language_id' => 4, 'source_id' => null, 'text' => 'Gattung und Baustoff der Jacht;'],
            ['id' => 38, 'node_id' => 19, 'language_id' => 1, 'source_id' => 37, 'text' => ''],
            ['id' => 39, 'node_id' => 20, 'language_id' => 4, 'source_id' => null, 'text' => 'bei Segeljachten die Segelfläche am Wind und die Anzahl der Masten, bei Jachten mit mechanischer Antriebskraft Anzahl, Art und Leistung der Motoren;'],
            ['id' => 40, 'node_id' => 20, 'language_id' => 1, 'source_id' => 39, 'text' => 'For sailing yachts, the sail area when sailing upwind and the number of masts; for yachts with mechanical propulsion, the number, type, and power of the engines;'],
            ['id' => 41, 'node_id' => 21, 'language_id' => 4, 'source_id' => null, 'text' => 'bei Jachten, die mit Radiotelephonie ausgerüstet sind, das Rufzeichen.'],
            ['id' => 42, 'node_id' => 21, 'language_id' => 1, 'source_id' => 41, 'text' => 'For yachts equipped with radiotelephony, the call sign.'],
            ['id' => 43, 'node_id' => 22, 'language_id' => 4, 'source_id' => null, 'text' => 'Jede Änderung einer eingetragenen Tatsache ist vom Eigentümer der Jacht dem Schweizerischen Seeschifffahrtsamt unverzüglich zu melden. Artikel 149 des Seeschifffahrtsgesetzes findet sinngemäss Anwendung.'],
            ['id' => 44, 'node_id' => 22, 'language_id' => 1, 'source_id' => 43, 'text' => 'Any change to a registered fact must be reported immediately by the owner of the yacht to the Swiss Maritime Navigation Office. Article 149 of the Maritime Navigation Act applies accordingly.'],
            ['id' => 45, 'node_id' => 23, 'language_id' => 4, 'source_id' => null, 'text' => 'Wirkung der Eintragung'],
            ['id' => 46, 'node_id' => 23, 'language_id' => 1, 'source_id' => 45, 'text' => 'Effect of registration'],
            ['id' => 47, 'node_id' => 24, 'language_id' => 4, 'source_id' => null, 'text' => 'Für eingetragene Jachten gelten die Bestimmungen der Artikel 1, 4, 7, 14 Absätze 2 und 3, 15 und 16 und die weiteren in dieser Verordnung anwendbar erklärten Bestimmungen des Seeschifffahrtsgesetzes und der Seeschifffahrtsverordnung vom 20. November 1956; für die Anwendung dieser Bestimmungen sind schweizerische Jachten den schweizerischen Seeschiffen gleichgestellt.'],
            ['id' => 48, 'node_id' => 24, 'language_id' => 1, 'source_id' => 47, 'text' => 'For registered yachts, the provisions of Articles 1, 4, 7, 14 paragraphs 2 and 3, 15 and 16, and the other provisions of the Maritime Navigation Act and the Maritime Navigation Ordinance of 20 November 1956 declared applicable in this regulation shall apply; for the application of these provisions, Swiss yachts shall be treated the same as Swiss ships.'],
            ['id' => 49, 'node_id' => 25, 'language_id' => 4, 'source_id' => null, 'text' => 'Die Eintragung einer Jacht im Schweizerischen Jachtregister berührt nur ihre Staatsangehörigkeit und ist ohne Einfluss auf das Eigentum und andere dingliche Rechte an der Jacht.'],
            ['id' => 50, 'node_id' => 25, 'language_id' => 1, 'source_id' => 49, 'text' => 'The registration of a yacht in the Swiss Yacht Register affects only its nationality and has no impact on ownership or other real rights concerning the yacht.'],
            ['id' => 51, 'node_id' => 26, 'language_id' => 4, 'source_id' => null, 'text' => 'Voraussetzungen für die Eintragung'],
            ['id' => 52, 'node_id' => 26, 'language_id' => 1, 'source_id' => 51, 'text' => 'Requirements for registration'],
            ['id' => 53, 'node_id' => 27, 'language_id' => 4, 'source_id' => null, 'text' => 'Im Allgemeinen'],
            ['id' => 54, 'node_id' => 27, 'language_id' => 1, 'source_id' => 27, 'text' => 'General provisions'],
            ['id' => 55, 'node_id' => 28, 'language_id' => 4, 'source_id' => null, 'text' => 'In das Schweizerische Jachtregister können nur Sport- und Vergnügungsschiffe eingetragen werden:'],
            ['id' => 56, 'node_id' => 28, 'language_id' => 1, 'source_id' => 55, 'text' => 'Only sports and pleasure vessels may be registered in the Swiss Yacht Register:'],
            ['id' => 57, 'node_id' => 29, 'language_id' => 4, 'source_id' => null, 'text' => 'die nach ihrer Grösse, Bauart und Ausrüstung für Fahrten auf See verwendet werden können;'],
            ['id' => 58, 'node_id' => 29, 'language_id' => 1, 'source_id' => 57, 'text' => 'which, based on their size, design, and equipment, can be used for voyages at sea;'],
            ['id' => 59, 'node_id' => 30, 'language_id' => 4, 'source_id' => null, 'text' => 'für welche die Bedingungen dieser Verordnung hinsichtlich Eigentümerschaft, Haftpflichtversicherung, Namengebung und Verfahren erfüllt sind;'],
            ['id' => 60, 'node_id' => 30, 'language_id' => 1, 'source_id' => 59, 'text' => 'for which the conditions of this regulation regarding ownership, liability insurance, naming, and procedures are fulfilled;'],
            ['id' => 61, 'node_id' => 31, 'language_id' => 4, 'source_id' => null, 'text' => 'die in keinem ausländischen öffentlichen Register eingetragen sind.'],
            ['id' => 62, 'node_id' => 31, 'language_id' => 1, 'source_id' => 61, 'text' => 'which are not registered in any foreign public register.'],
            ['id' => 63, 'node_id' => 32, 'language_id' => 4, 'source_id' => null, 'text' => 'Eigentümerschaft'],
            ['id' => 64, 'node_id' => 32, 'language_id' => 1, 'source_id' => 63, 'text' => 'Ownership'],
            ['id' => 65, 'node_id' => 33, 'language_id' => 4, 'source_id' => null, 'text' => 'Eigentümer einer schweizerischen Jacht müssen natürliche Personen mit Schweizer Bürgerrecht oder Wohnsitz in der Schweiz oder juristische Personen mit Sitz in der Schweiz sein.'],
            ['id' => 66, 'node_id' => 33, 'language_id' => 1, 'source_id' => 65, 'text' => 'Owners of a Swiss yacht must be natural persons with Swiss citizenship or residence in Switzerland, or legal entities with their registered office in Switzerland.'],
            ['id' => 67, 'node_id' => 34, 'language_id' => 4, 'source_id' => null, 'text' => 'Juristische Personen müssen zudem ihre tatsächliche Verwaltung in der Schweiz haben und im Handelsregister eingetragen sein.'],
            ['id' => 68, 'node_id' => 34, 'language_id' => 1, 'source_id' => 67, 'text' => 'Legal entities must also have their actual management in Switzerland and be registered in the commercial register.'],
            ['id' => 69, 'node_id' => 35, 'language_id' => 4, 'source_id' => null, 'text' => 'Das Schweizerische Seeschifffahrtsamt kann verlangen, dass sich die Eigentümer über die Art der Finanzierung des Erwerbs und des Betriebs der Jacht ausweisen.'],
            ['id' => 70, 'node_id' => 35, 'language_id' => 1, 'source_id' => 69, 'text' => 'The Swiss Maritime Navigation Office may require owners to provide information about the financing of the acquisition and operation of the yacht.'],
            ['id' => 71, 'node_id' => 36, 'language_id' => 4, 'source_id' => null, 'text' => 'Seetüchtigkeit'],
            ['id' => 72, 'node_id' => 36, 'language_id' => 1, 'source_id' => 71, 'text' => 'Seaworthiness'],
            ['id' => 73, 'node_id' => 37, 'language_id' => 4, 'source_id' => null, 'text' => 'Die Jacht muss für die Fahrt auf See geeignet, entsprechend gebaut und ausgerüstet sein. Das Schweizerische Seeschifffahrtsamt kann eine Bescheinigung über die Seetüchtigkeit durch eine Behörde oder anerkannte Organisation verlangen. Es erlässt, nach Anhören der beteiligten Kreise, Richtlinien für die Ausrüstung der Jachten, die mindestens den Anforderungen entsprechen müssen, die für Sport- und Vergnügungsschiffe auf schweizerischen Binnengewässern vorgeschrieben sind.'],
            ['id' => 74, 'node_id' => 37, 'language_id' => 1, 'source_id' => 73, 'text' => 'The yacht must be suitable for voyages at sea, properly constructed, and equipped accordingly. The Swiss Maritime Navigation Office may require a certificate of seaworthiness issued by an authority or recognized organization. After consulting the parties involved, it issues guidelines for the equipment of yachts, which must at least meet the requirements prescribed for sports and pleasure vessels on Swiss inland waters.'],
            ['id' => 75, 'node_id' => 38, 'language_id' => 4, 'source_id' => null, 'text' => 'Für das Erstellen und Betreiben von Fernmeldeanlagen gelten die Vorschriften des Fernmelderechts.'],
            ['id' => 76, 'node_id' => 38, 'language_id' => 1, 'source_id' => 75, 'text' => 'The provisions of telecommunications law apply to the installation and operation of radio communication systems.'],

            // swiss yacht equipment
            ['id' => 77, 'node_id' => 39, 'language_id' => 1, 'source_id' => null, 'text' => 'A. Minimum equipment required (Pt. I. – V.)'],
            ['id' => 78, 'node_id' => 40, 'language_id' => 1, 'source_id' => null, 'text' => 'I. Safety equipment'],
            ['id' => 79, 'node_id' => 41, 'language_id' => 1, 'source_id' => null, 'text' => 'Device(s) for detection and rescue of persons over board'],
            ['id' => 80, 'node_id' => 42, 'language_id' => 1, 'source_id' => null, 'text' => 'Three red pyrotechnic flares, three distress parachute rockets, two smoke signals'],
            ['id' => 81, 'node_id' => 43, 'language_id' => 1, 'source_id' => null, 'text' => 'Signalling mirror'],
            ['id' => 82, 'node_id' => 44, 'language_id' => 1, 'source_id' => null, 'text' => 'Distress horn and whistle'],
            ['id' => 83, 'node_id' => 45, 'language_id' => 1, 'source_id' => null, 'text' => 'One or several life rafts designed for all persons aboard and tailored to the area of operation,type approved according to ISO 9650-1 (> 24h) easily accessible and deployable. The raft(s) must be examined and maintained according to the manufacturer’s specifications.'],

        ];

        foreach ($requirementTexts as $key => $requirementText) {
            ReqSpecNodeText::create($requirementText);

        }
    }
}
<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Clause;
use App\Models\DocumentNode;
use App\Models\RegulationClause;
use App\Models\Country;
use App\Models\Language;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use function App\Http\Controllers\redirect;


class RegulationController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        $regulations = Regulation::orderBy('country_id', 'asc')->paginate(10);

        return view('admin.requirement.regulation.index', [
            'regulations' => $regulations
        ]);
    }

    // Controller method
    public function show($regulationId)
    {
        $languageId = 1;

        /* Works but is chldren functionin DocumentNode repleaces query here
                $rootNodes = DocumentNode::whereNull('parent_id')
                    ->whereHasMorph('documentable', [RegulationClause::class], function ($query) use ($regulationId) {
                        $query->where('regulation_id', $regulationId);
                    })
                    ->with(['documentable' => function ($query) {
                        $query->where('language_id', 1);
                    }, 'children'])
                    ->orderBy('sort_order')
                    ->get();
        */

        $rootNodes = DocumentNode::whereNull('parent_id')
            ->whereHasMorph('documentable', [RegulationClause::class], function ($query) use ($regulationId) {
                $query->where('regulation_id', $regulationId);
            })
            ->with('children') // eager load children for recursive traversal
            ->orderBy('sort_order')
            ->get();


        $mapNode = function ($node) use (&$mapNode, $regulationId, $languageId) {
            $clause = $node->clauseFor($regulationId, $languageId)->first();

            /* Never workde
           $node->clauseFor($regId, $langId)->first()?->text;
            */

            return [
                'id' => $node->id,
                'node_type' => $node->node_type,
                'label' => $node->label,
                'text' => optional($clause)->text,
                'language_id' => optional($clause)->language_id,
                'children' => $node->children->map(fn($child) => $mapNode($child))->values()->all(),
            ];
        };

        $structured = $rootNodes->map($mapNode)->values()->all();

        return response()->json($structured);

        /*
        // Recursive function to map nodes and their children
        $mapNode = function ($node) use (&$mapNode) {
            return [
                'id' => $node->id,
                'node_type' => $node->node_type,
                'label' => $node->label,
                'text' => optional($node->documentable)->text, // safe access to RegulationClause text
                'language_id' => optional($node->documentable)->language_id,
                'children' => $node->children->map($mapNode)->values()->all(), // recursively map children
            ];
        };

        // Map all root nodes
        $result = $rootNodes->map($mapNode)->values()->all();

        return response()->json($result);
   */
    }

    protected function transformNode(DocumentNode $node)
    {
        return [
            'id' => $node->id,
            'node_type' => $node->node_type,
            'label' => $node->label,
            'text' => optional($node->documentable)->text, // nullable if no matching language
            'children' => $node->children->map(function ($child) {
                return $this->transformNode($child);
            }),
        ];
    }


    public function create()
    {
        $countries = Country::all();
        $languages = Language::all();

        return view('admin.requirement.regulation.create', [
            'languages' => $languages,
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'regulator' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
            'version' => 'required|string|max:255',
            'issue_date' => 'required|string|max:255',
            'deprecate_date' => 'string|max:255',
            'current' => 'boolean',
            'language_id' => 'required|integer|exists:languages,id',
            'url' => 'required|string|max:255',
        ]);

        Regulation::create($validated);

        return redirect()->route('admin.regulations.index');
    }
}
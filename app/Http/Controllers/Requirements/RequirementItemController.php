<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Clause;
use App\Models\CatalogCompany;
use App\Models\DocumentNode;
use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\ReqText;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqItem;
use App\Models\RequirementTextNode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Redirect;

// use function App\Http\Controllers\redirect;


class RequirementItemController extends Controller
{
    public function __construct()
    {
    }

    public function index($id) // returns list of all requirements within selected requirement category
    {
        $language_id = 1;

        // returns category meta info
        $category = ReqGroup::select(['name', 'description'])->findOrFail($id);

        // Get requirement sources + eager-load only top-level nodes with texts (filtered by language)
        $sources = ReqItem::where('req_spec_group_id', $id)
            ->with(['nodes' => function ($query) use ($language_id) {
                $query->whereNull('parent_id')
                    ->with(['texts' => function ($query) use ($language_id) {
                        $query->where('language_id', $language_id)
                            ->select('id', 'node_id', 'text', 'language_id');
                    }]);
            }])
            ->get();

        // Transform for view: one row per source + its top-level node text (if exists)
        $requirements = $sources->map(function ($source) {
            // Get the first top-level node (if any)
            $node = $source->nodes->first();
            $text = $node?->texts->first()?->text ?? '[No title available]';

            return [
                'id' => $source->id,
                'version' => $source->version,
                'country' => $source->country->name ?? '',
                'regulator' => $source->company->name ?? '',
                'name' => $text,
            ];
        });

        return view('admin.requirement.category.show', compact('category', 'requirements'));
    }

    public function create($requirementCategoryId)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.requirement.source.create', [
            'requirementSourceId' => $requirementCategoryId,
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requirement_category_id' => 'required|integer|exists:requirement_categories,id',
            'reference' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'company_id' => 'required|integer|exists:companies,id',
            'country_id' => 'required|integer|exists:countries,id',
            'version' => 'required|string|max:255',
            'issue_date' => 'required|string|max:255',
            'deprecate_date' => 'string|max:255',
            'current' => 'boolean',
            'language_id' => 'required|integer|exists:languages,id',
            'url' => 'required|string|max:255',
        ]);

        ReqItem::create($validated);

        return redirect()->route('requirement.category.show', ['id' => $validated['requirement_category_id']]);

        // return redirect()->route('admin.requirement.category.show');
    }

    public function show($requirementId)
    {
        $languageId = 1;

        // Load top-level nodes with their children and texts in the given language
        $rootNodes = ReqNode::whereNull('parent_id')
            ->where('req_group_id', $requirementId)
            ->with([
                'texts' => fn($query) => $query->where('language_id', $languageId),
                'children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.children.children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                // repeat as deep as needed
            ])
            ->orderBy('sort_order')
            ->get();

        // Convert to structured array
        $structured = $rootNodes->map(fn(ReqNode $node) => $this->buildNode($node))->all();

        // Provide defined values for view (adjust to your schema)
        $requirementCategory = ReqGroup::findOrFail($requirementId);
        $title = $requirementCategory->name ?? ('Requirement #' . $requirementCategory->id);
        // $title2 = ReqNode::findOrFail($requirementId)->Parent->texts => fn($q) => $q->where('language_id', $languageId);

        return view('admin.requirement.source.show', [
            'requirementCategory'   => $requirementCategory,
            'regulationTitle'       => $title,
            'regulationId'          => $requirementId,
            'languageId'            => $languageId,
            'structure'             => $structured,
        ]);
    }
    protected function buildNode(ReqNode $node): array
    {
        $blocked = ['Efordnis', 'Requirement'];
//        $hasReq  = $this->hasReqDesc($node, $blocked);

        // immediate children contain a Requirement?
        $hasReqChild = $node->children->contains(
            fn ($c) => $this->isRequirementNode($c, $blocked)
        );

        $visibleChildren = $node->children
            ->sortBy('sort_order')
            ->reject(fn ($c) => $this->isRequirementNode($c, $blocked)) // hide req children
            ->values();

        return [
            'id'            => $node->id,
            'node'          => $node->node,
            'has_requirements_child' => $hasReqChild,
//            'has_requirements' => $this->hasReqDesc($node, $blocked),
            'texts' => $node->texts->map(fn ($text) => [
                    'id'            => $text->id,
                    'identifier'    => $text->identifier,
                    'text'          => $text->text,
                    'language'      => $text->language_id,
                ])->values()->all(),
            'children' => $visibleChildren
                ->map(fn(ReqNode $child) => $this->buildNode($child))
                ->all(),
        ];
    }

    protected function hasReqDesc(ReqNode $node, array $blocked): bool
    {
        foreach ($node->children as $c) {
            if ($this->isRequirementNode($c, $blocked) || $this->hasReqDesc($c, $blocked)) {
                return true;
            }
        }
        return false;
    }

    protected function isRequirementNode(ReqNode $n, array $blocked): bool
    {
        return $n->texts->contains(fn ($t) => in_array(trim($t->identifier), $blocked, true));
    }


    public function edit($regulationId)
    {
        return view('admin.requirement.regulation.edit', compact('regulationId'));
    }

    // Regulation Text Controllers
    public function createRegulationText($regulationId)
    {
        return view('admin.requirement.regulation.edit', compact('regulationId'));
    }

    public function storeRegulationText(Request $request)
    {
        $clause = ReqText::create([
            'regulation_id' => $request->input('regulation_id'),
            'language_id' => $request->input('language_id'),
            'parent_id' => $request->input('parent_id'),
            'reference' => $request->input('reference'),
            'text' => $request->input('text'),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return response()->json(['success' => true, 'clause' => $clause]);
    }

    public function editRegulationText(Request $request, $id)
    {
        $clause = ReqText::findOrFail($id);
        $clause->update([
            'reference' => $request->input('reference'),
            'text' => $request->input('text'),
        ]);

        return response()->json(['success' => true]);
    }



public function showRequirements(int $nodeId)
{
    $languageId = 1;
    // include both spellings just in case
    $requirementIds = ['Requirement', 'Erfordnis', 'Erfordernis'];

    $clause = ReqNode::with([
        // clause texts
        'texts' => fn ($q) => $q->where('language_id', $languageId),

        // only children that are requirements
        'children' => fn ($q) => $q->whereHas('texts', fn ($t) =>
        $t->whereIn('identifier', $requirementIds)
        )->orderBy('sort_order'),

        // texts for those requirement-children
        'children.texts' => fn ($q) => $q->where('language_id', $languageId),
    ])->findOrFail($nodeId);

    // shape data for the Blade
    $data = [
        'id'    => $clause->id,
        'node'  => $clause->node,
        'texts' => $clause->texts->map(fn ($t) => [
            'id'        => $t->id,
            'text'      => $t->text,
            'language'  => $t->language_id,
        ])->values()->all(),
        'requirements' => $clause->children->map(fn (ReqNode $child) => [
            'id'    => $child->id,
            'node'  => $child->node,
            'texts' => $child->texts->map(fn ($t) => [
                'id'         => $t->id,
                'identifier' => $t->identifier,
                'text'       => $t->text,
                'language'   => $t->language_id,
            ])->values()->all(),
        ])->values()->all(),
    ];

    return view('admin.requirement.source.requirements', ['clause' => $data]);
}

}
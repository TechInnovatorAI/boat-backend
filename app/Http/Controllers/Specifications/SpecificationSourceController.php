<?php

namespace App\Http\Controllers\Specifications;

use App\Models\Clause;
use App\Models\CatalogCompany;
use App\Models\DocumentNode;
use App\Models\RequirementCategory;
use App\Models\RequirementText;
use App\Models\Country;
use App\Models\Language;
use App\Models\RequirementSource;
use App\Models\RequirementTextNode;
use App\Models\SpecificationCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Redirect;

// use function App\Http\Controllers\redirect;


class SpecificationSourceController extends Controller
{
    public function __construct()
    {
    }

    public function index($id) // returns list of all requirements within selected requirement category
    {
        $language_id = 1;

        // returns category meta info
        $category = SpecificationCategory::select(['name', 'description'])->findOrFail($id);

        // Get requirement sources + eager-load only top-level nodes with texts (filtered by language)
        $sources = SpecificationSource::where('specification_category_id', $id)
            ->with(['nodes' => function ($query) use ($language_id) {
                $query->whereNull('parent_id')
                    ->with(['texts' => function ($query) use ($language_id) {
                        $query->where('language_id', $language_id)
                            ->select('id', 'node_id', 'text', 'language_id');
                    }]);
            }])
            ->get();

        // Transform for view: one row per source + its top-level node text (if exists)
        $specifications = $sources->map(function ($source) {
            // Get the first top-level node (if any)
            $node = $source->nodes->first();
            $text = $node?->texts->first()?->text ?? '[No title available]';

            return [
                'id' => $source->id,
                'name' => $text,
                'version' => $source->version,
                'country' => $source->country->name ?? '',
                'regulator' => $source->company->name ?? '',

            ];
        });

        return view('admin.specification.source.show', compact('category', 'requirements'));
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

        RequirementSource::create($validated);

        return redirect()->route('requirement.category.show', ['id' => $validated['requirement_category_id']]);

        // return redirect()->route('admin.requirement.category.show');
    }

    public function show($requirementId)
    {
        $languageId = 1;

        $requirementCategory = RequirementSource::with('category')->findOrFail($requirementId)->category?->only(['name',
            'description']);

        $title = RequirementTextNode::whereNull('parent_id')
            ->where('requirement_source_id', $requirementId)
            ->with(['texts' => function ($query) use ($languageId) {
                $query->where('language_id', $languageId);
            }])
            ->orderBy('sort_order')
            ->get();

        // Load top-level nodes with their children and texts in the given language
        $rootNodes = RequirementTextNode::whereNull('parent_id')
            ->where('requirement_source_id', $requirementId)
            ->with([
                'texts' => fn($query) => $query->where('language_id', $languageId),
                'children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                'children.children.children.texts' => fn($query) => $query->where('language_id', $languageId),
                // repeat as deep as needed
            ])
            ->orderBy('sort_order')
            ->get();

        // Convert to structured array
        $structured = $rootNodes->map(fn($node) => $this->buildNode($node));
        // dd($structured);
        return view('admin.requirement.source.show', [
            'requirementCategory' => $requirementCategory,
            'regulationTitle' => $title,
            'regulationId' => $requirementId,
            'languageId' => $languageId,
            'structure' => $structured,
        ]);
    }

    protected function buildNode(RequirementTextNode $node)
    {
        return [
            'id' => $node->id,
            'node' => $node->node,
            'texts' => $node->texts->map(function ($text) {
                return [
                    'id' => $text->id,
                    'reference' => $text->node ?? null,
                    'text' => $text->text,
                ];
            }),
            'children' => $node->children
                ->sortBy('sort_order')
                ->values()
                ->map(fn($child) => $this->buildNode($child)),
        ];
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
        $clause = RequirementText::create([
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
        $clause = RequirementText::findOrFail($id);
        $clause->update([
            'reference' => $request->input('reference'),
            'text' => $request->input('text'),
        ]);

        return response()->json(['success' => true]);
    }

}
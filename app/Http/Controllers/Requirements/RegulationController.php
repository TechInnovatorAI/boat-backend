<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Clause;
use App\Models\DocumentNode;
use App\Models\RegulationText;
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

    public function create()
    {
        $countries = Country::all();
        $languages = Language::all();

        return view('admin.requirement.regulation.create', [
            'languages' => $languages,
            'countries' => $countries
        ]);
    }

    public function show($regulationId)
    {
        $languageId = 1;
        $regulationTitle = RegulationText::title($regulationId, $languageId)->first();;

        // Load root-level nodes (no parent), eager load children recursively
        $parent_id = RegulationText::title($regulationId, $languageId);

        $structured = $parent_id->map(fn($parent) => $this->buildNode($parent, $regulationId, $languageId));

        return view('admin.requirement.regulation.show', [
            'regulationTitle' => $regulationTitle,
            'regulationId' => $regulationId,
            'languageId' => $languageId,
            'structure' => $structured,
        ]);
    }

    protected function buildNode(RegulationText $node, $regulationId, $languageId)
    {
        $parent = $node->clauseFor($regulationId, $languageId)->get();

        return [
            'id' => $node->id,
            'texts' => $parent->map(function ($text) {
                return [
                    'id' => $text->id,
                    'reference' => $text->reference,
                    'text' => $text->text,
                ];
            }),
            'children' => $node->children->map(fn($child) => $this->buildNode($child, $regulationId, $languageId)),
        ];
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
        $clause = RegulationText::create([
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
        $clause = RegulationText::findOrFail($id);
        $clause->update([
            'reference' => $request->input('reference'),
            'text' => $request->input('text'),
        ]);

        return response()->json(['success' => true]);
    }

}
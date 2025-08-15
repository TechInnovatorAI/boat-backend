<?php

namespace App\Http\Controllers\Requirements;

use App\Models\CatalogCompany;
use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\ReqText;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqItem;
use App\Services\Requirements\RequirementTreeService;
use App\Models\RequirementTextNode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RequirementNodeController extends Controller
{
    public function __construct()
    {
    }

    public function index(RequirementTreeService $svc, int $requirementId)
    {
        $languageId = 1;

        $structured = $svc->treeForGroup($requirementId, $languageId);

        $requirementCategory = ReqGroup::findOrFail($requirementId);
        $title = $requirementCategory->name ?? ('Requirement #'.$requirementCategory->id);

        return view('admin.requirement.nodes.show', [
            'requirementCategory' => $requirementCategory,
            'regulationTitle'     => $title,
            'regulationId'        => $requirementId,
            'languageId'          => $languageId,
            'structure'           => $structured,
        ]);
    }

    public function nodeRequirements(RequirementTreeService $svc, int $nodeId)
    {
        $languageId = 1;
        $clause = $svc->clauseWithChildRequirements($nodeId, $languageId);
        return view('admin.requirement.source.requirements', ['clause' => $clause]);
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
}
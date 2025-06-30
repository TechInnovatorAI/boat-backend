<?php

namespace App\Http\Controllers\Requirements;


use App\Models\RequirementCategory;
use App\Models\RequirementText;
use App\Models\Country;
use App\Models\Language;
use App\Models\RequirementSource;
use App\Models\RequirementTextNode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Spatie\Permission\Models\Role;

class RequirementTextController extends Controller
{
    public function __construct()
    {
    }

    public function index()
        // not used as index of a requirement's text is the show function in the requirement source controller
    {
    }

    public function createChild($parentId)
    {
        $languageId = 1;
        $parent = RequirementTextNode::findOrFail($parentId);
        $siblings = RequirementTextNode::where('parent_id', $parentId)
            ->orderBy('sort_order')
            ->get();

        return view('admin.requirement.text.create', [
            'parent' => $parent,
            'siblings' => $siblings,
            'requirementSourceId' => $parent->requirement_source_id,
            'languageId' => $languageId,
        ]);
    }

    public function show($requirementId)
    {

    }

    public function storeChild(Request $request)
    {
        $request->validate([
            'node' => 'required|string|max:255',
            'text' => 'required|string',
            'parent_id' => 'required|exists:requirement_text_nodes,id',
            'requirement_source_id' => 'required|exists:requirement_sources,id',
            'language_id' => 'required|exists:languages,id',
            'sort_order' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            // Step 1: Shift siblings below new entry
            RequirementTextNode::where('parent_id', $request->parent_id)
                ->where('sort_order', '>=', $request->sort_order)
                ->increment('sort_order');

            // Step 2: Create the new node
            $node = RequirementTextNode::create([
                'node' => $request->node,
                'parent_id' => $request->parent_id,
                'requirement_source_id' => $request->requirement_source_id,
                'sort_order' => $request->sort_order,
            ]);

            // Step 3: Add the text for this node in the user's language
            RequirementText::create([
                'node_id' => $node->id,
                'language_id' => $request->language_id,
                'text' => $request->text,
                'sort_order' => 1,
            ]);
        });

        return redirect()->route('requirements.index', ['id' => $request->requirement_source_id])
            ->with('success', 'Child node added.');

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
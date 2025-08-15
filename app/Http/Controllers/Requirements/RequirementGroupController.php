<?php

namespace App\Http\Controllers\Requirements;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use App\Services\Requirements\ReqGroupService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class RequirementGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request, ReqGroupService $service)
    {
        $requirementCategories = $service->getParentReqCategories();

        return view('admin.requirement.groups.index', [
            'requirementCategories' => $requirementCategories,
        ]);
    }

    public function create()
    {
        return view('admin.requirement.groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:teams,name',
            'description' => 'required|string'
        ]);

        ReqGroup::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.category.index')
            ->with('status', 'Requirement category successfully created');
    }

    public function children($id)
    {
        $requirementCategory = ReqGroup::findOrFail($id);

        $requirementSources = $requirementCategory->children;

        return view('admin.requirement.groups.children', [
                'requirementCategory' => $requirementCategory,
                'requirementSources' => $requirementSources,
            ]
        );
    }
    public function createChild(ReqGroup $id)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.requirement.groups.createChild', [
            'reqGroupId' => $id->id,
            'reqGroupType' => $id->type,
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }

    public function storeChild(Request $request)
    {
        $request->validate([
            'parent_id' => 'required|exists:req_groups,id',
            'name' => 'required|string',
            'type' => 'required|string',
            'description' => 'required|string',
            'can_select' => 'required|boolean',
        ]);

        ReqGroup::create([
            'parent_id' => $request->requirementGroupId,
            'name' => $request->name,
            'type' => $request->type,
            'can_select' => $request->can_select,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.group.index')
            ->with('status', 'Requirement category successfully created');
    }
}
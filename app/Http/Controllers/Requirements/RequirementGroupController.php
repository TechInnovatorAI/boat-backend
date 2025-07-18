<?php

namespace App\Http\Controllers\Requirements;

use App\Models\ReqSpecGroup;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;


class RequirementGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $requirementCategories = ReqSpecGroup::whereNull('parent_id')
            ->where('type', 'requirement')
            ->orderBy('sort_order', 'asc')
            ->paginate(100);

        return view('admin.requirement.category.index', [
            'requirementCategories' => $requirementCategories,
        ]);
    }

    public function create()
    {
        return view('admin.requirement.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:teams,name',
            'description' => 'required|string'
        ]);

        ReqSpecGroup::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.category.index')
            ->with('status', 'Requirement category successfully created');
    }

    public function show($id)
    {
        $requirementCategory = ReqSpecGroup::findOrFail($id);

        $requirementSources = $requirementCategory->children;

        return view('admin.requirement.category.show', [
                'requirementCategory' => $requirementCategory,
                'requirementSources' => $requirementSources,
            ]
        );
    }
}
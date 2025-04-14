<?php

namespace App\Http\Controllers\Requirements;

use App\Models\RequirementCategory;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;


class RequirementCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $requirementCategories = RequirementCategory::orderBy('name', 'asc')->paginate(100);

        //       dd($requirementCategories);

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

        RequirementCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect('requirements')->with('status', 'Requirement category successfully created');
    }

    public function show($id)
    {
        $requirementCategory = RequirementCategory::findOrFail($id);
        
        return view('admin.requirement.category.show', [
                'requirementCategory' => $requirementCategory,

            ]
        );
    }

}

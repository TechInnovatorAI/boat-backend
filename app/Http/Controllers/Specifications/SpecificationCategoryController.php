<?php

namespace App\Http\Controllers\Specifications;

use App\Models\SpecificationCategory;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;

class SpecificationCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $specificationCategories = SpecificationCategory::orderBy('name', 'asc')->paginate(100);

        return view('admin.specification.category.index', [
            'specificationCategories' => $specificationCategories,
        ]);
    }

    public function create()
    {
        return view('admin.specification.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:teams,name',
            'description' => 'required|string'
        ]);

        SpecificationCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('specification.category.index')
            ->with('status', 'specification category successfully created');
    }

    public function show($id)
    {
        $specificationCategory = SpecificationCategory::findOrFail($id);

        $specificationSources = $specificationCategory->Sources;
        
        return view('admin.specification.category.show', [
                'specificationCategory' => $specificationCategory,
                'specificationSources' => $specificationSources,
            ]
        );
    }
}

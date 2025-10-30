<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpecificationCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SpecificationCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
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

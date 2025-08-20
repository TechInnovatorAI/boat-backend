<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpecificationCategory;
use Illuminate\Http\Request;

class SpcGroupIndex
{
    public function __invoke(Request $request)
    {
        $specificationCategories = SpecificationCategory::orderBy('name', 'asc')->paginate(100);

        return view('admin.specification.groups.index', [
            'specificationCategories' => $specificationCategories,
        ]);
    }
}
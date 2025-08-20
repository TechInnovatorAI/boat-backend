<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpecificationCategory;
use Illuminate\Http\Request;

class SpcGroupChildren
{
    public function __invoke(Request $request, $group)
    {
        $reqGroup = SpecificationCategory::findOrFail($group);
        $children = $reqGroup->Sources;

        return view('admin.specification.groups.children', [
                'reqGroup' => $reqGroup,
                'children' => $children,
            ]
        );
    }
}
<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupChildren
{
    public function __invoke(SpcGroup $group)
    {
        $id = $group->id;
        $spcGroup = SpcGroup::findOrFail($id);

        $children = $spcGroup->children;

        return view('admin.specification.groups.children', [
                'spcGroup' => $spcGroup,
                'children' => $children,
            ]
        );
    }
}
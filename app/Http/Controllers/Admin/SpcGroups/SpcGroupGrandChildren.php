<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupGrandChildren
{
    public function __invoke(SpcGroup $group, SpcGroup $group2)
    {
        // safety: ensure group2 is actually a child of group
        abort_if($group2->parent_id !== $group->id, 404);

        $spcGroup = $group2;
        $children = $spcGroup->children()->orderBy('sort_order')->get();;

        return view('admin.specification.groups.grandchildren', [
                'parent'   => $group,
                'group' => $group,
                'group2' => $group2,
                'spcGroup' => $spcGroup,
                'children' => $children,
            ]
        );
    }
}
<?php

namespace App\Http\Controllers\Yacht\Web\System;

use App\Models\SpcGroup;
use App\Models\User;
use App\Models\Yacht;
use Illuminate\Http\Request;

class YachtSystemGrandChildren
{
    public function __invoke(User $user, Yacht $yacht, SpcGroup $group, SpcGroup $group2)
    {
        // safety: ensure group2 is actually a child of group
        abort_if($group2->parent_id !== $group->id, 404);

        $spcGroup = $group2;
        $children = $spcGroup->children()->orderBy('sort_order')->get();;

        return view('yacht.system.select.grandchildren', [
                'parent'   => $group,
                'group' => $group,
                'group2' => $group2,
                'spcGroup' => $spcGroup,
                'children' => $children,
            ]
        );
    }
}
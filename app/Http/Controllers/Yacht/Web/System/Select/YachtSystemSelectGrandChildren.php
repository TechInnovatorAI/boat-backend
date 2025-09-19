<?php

namespace App\Http\Controllers\Yacht\Web\System\Select;

use App\Models\SpcGroup;
use App\Models\User;
use App\Models\Yacht;

class YachtSystemSelectGrandChildren
{
    public function __invoke(User $user, Yacht $yacht, SpcGroup $group, SpcGroup $group2)
    {
        // safety: ensure group2 is actually a child of group
        abort_if($group2->parent_id !== $group->id, 404);

        $spcGroup = $group2;
        $children = $group2->children()->orderBy('sort_order', 'asc')->get();;

        return view('yacht.system.select.grandchildren', [
                'user'      => $user,
                'yacht'     => $yacht,
                'parent'    => $group,
                'group'     => $group,
                'group2'    => $group2,
                'spcGroup'  => $spcGroup,
                'children'  => $children,
            ]
        );
    }
}
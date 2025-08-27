<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\SpcGroup;
use App\Models\User;
use App\Models\Yacht;

class YachtSystemCloneSelectSpcGroupChildren
{
    public function __invoke(User $user, Yacht $yacht, SpcGroup $group)
    {
        $children = $group->children()->orderBy('sort_order', 'asc')->get();;

        return view('yacht.system.clone.SpcGroupChildren', [
            'yacht' => $yacht,
            'user' => $user,
            'spcGroup' => $group,
            'children' => $children,

            ]
        );
    }
}
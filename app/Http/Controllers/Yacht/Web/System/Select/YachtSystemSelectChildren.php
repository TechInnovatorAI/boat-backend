<?php

namespace App\Http\Controllers\Yacht\Web\System\Select;

use App\Models\SpcGroup;
use App\Models\User;
use App\Models\Yacht;

class YachtSystemSelectChildren
{
    public function __invoke(User $user, Yacht $yacht, SpcGroup $group)
    {
        $children = $group->children()->orderBy('sort_order', 'asc')->get();;

        return view('yacht.system.select.children', [
            'yacht' => $yacht,
            'user' => $user,
            'spcGroup' => $group,
            'children' => $children,

            ]
        );
    }
}
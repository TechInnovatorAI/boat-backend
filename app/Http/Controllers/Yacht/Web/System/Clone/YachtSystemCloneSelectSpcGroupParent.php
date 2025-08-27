<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\User;
use App\Models\Yacht;
use App\Services\Specifications\SpcGroupService;
use Illuminate\Http\Request;

class YachtSystemCloneSelectSpcGroupParent
{
    public function __invoke(Request $request, SpcGroupService $service, User $user, Yacht $yacht)
    {
        $spcGroups = $service->getParentSpcGroups();

        return view('yacht.system.clone.SpcGroupParents', [
            'spcGroups' => $spcGroups,
            'user' => $user,
            'yacht' => $yacht,
        ]);
    }
}
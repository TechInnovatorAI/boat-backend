<?php

namespace App\Http\Controllers\Yacht\Web\System\Select;

use App\Models\User;
use App\Models\Yacht;
use App\Services\Specifications\SpcGroupService;
use Illuminate\Http\Request;

class YachtSystemSelectGroups
{
    public function __invoke(Request $request, SpcGroupService $service, User $user, Yacht $yacht)
    {
        $spcGroups = $service->getParentSpcGroups();

        return view('yacht.system.select.index', [
            'spcGroups' => $spcGroups,
            'user' => $user,
            'yacht' => $yacht,
        ]);
    }
}
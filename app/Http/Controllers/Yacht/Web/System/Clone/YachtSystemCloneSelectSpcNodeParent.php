<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\SpcGroup;
use App\Models\User;
use App\Models\Yacht;

use App\Services\Specifications\SpcNodeService;
use Illuminate\Http\Request;

class YachtSystemCloneSelectSpcNodeParent
{
    public function __invoke(Request $request, SpcNodeService $service, User $user, Yacht $yacht, SpcGroup $group, SpcGroup $group2)
    {
        $perPage = (int) $request->input('per_page', 100);
        $languageId = (int) $request->input('language_id', 1);

        $spcNodes = $service->getParentSpcNodesByGroup($group2->id, $perPage, $languageId);

        return view('yacht.system.clone.SpcNodeParents', [
            'spcNodes' => $spcNodes,
            'user' => $user,
            'yacht' => $yacht,
            'group' => $group,
            'group2' => $group2,
        ]);
    }
}
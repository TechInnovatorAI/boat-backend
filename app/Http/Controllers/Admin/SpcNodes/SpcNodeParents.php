<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Services\Specifications\SpcGroupService;
use App\Services\Specifications\SpcNodeService;
use App\Services\Specifications\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodeParents
{
    public function __invoke(Request $request, SpcNodeService $service, SpcGroup $group, SpcGroup $group2)
    {
        $perPage = (int) $request->input('per_page', 100);

        // $languageId = (int) $request->input('language_id', 1);
        $languageId = 1;
        $spcNodes = $service->getParentSpcNodesByGroup($group2->id, $perPage, $languageId);

        return view('yacht.system.clone.SpcNodeParents', [
            'spcNodes' => $spcNodes,
            'group' => $group,
            'group2' => $group2,
        ]);
    }
}

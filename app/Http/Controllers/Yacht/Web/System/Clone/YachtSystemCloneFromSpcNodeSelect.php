<?php

namespace App\Http\Controllers\Yacht\Web\System\Clone;

use App\Models\SpcGroup;
use App\Services\Specifications\SpecificationTreeService;

class YachtSystemCloneFromSpcNodeSelect
{
    public function __invoke(SpecificationTreeService $svc, SpcGroup $group)
    {
        $languageId = 1;
        $groupId = $group->id;

        $structured = $svc->treeForGroup($groupId, $languageId);

        $spcGroup = SpcGroup::findOrFail($groupId);
        $title = $spcGroup->name ?? ('Specification #'.$spcGroup->id);

        return view('yacht.system.clone.spcNodesIndex', [
            'spcGroup'      => $spcGroup,
            'spcGroupTitle' => $title,
            'spcGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin\SpcNodes;

use App\Models\SpcGroup;
use App\Services\Specifications\SpcGroupService;
use App\Services\Specifications\SpecificationTreeService;
use Illuminate\Http\Request;

class SpcNodesIndex
{
    public function __invoke(SpecificationTreeService $svc, SpcGroup $group)
    {
        $languageId = 1;
        $groupId = $group->id;

        $structured = $svc->treeForGroup($groupId, $languageId);

        $spcGroup = SpcGroup::findOrFail($groupId);
        $title = $spcGroup->name ?? ('Specification #'.$spcGroup->id);

        return view('admin.specification.nodes.index', [
            'spcGroup'      => $spcGroup,
            'spcGroupTitle' => $title,
            'spcGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ]);
    }

}

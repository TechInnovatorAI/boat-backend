<?php

namespace App\Http\Controllers\Admin\ReqNodes;

use App\Models\ReqGroup;
use App\Services\Requirements\ReqGroupService;
use App\Services\Requirements\RequirementTreeService;
use Illuminate\Http\Request;

class ReqNodesIndex
{
    public function __invoke(RequirementTreeService $svc, ReqGroup $group)
    {
        $languageId = 1;
        $groupId = $group->id;

        $structured = $svc->treeForGroup($groupId, $languageId);

        $reqGroup = ReqGroup::findOrFail($groupId);
        $title = $reqGroup->name ?? ('Requirement #'.$reqGroup->id);

        return view('admin.requirement.nodes.index', [
            'reqGroup'      => $reqGroup,
            'regGroupTitle' => $title,
            'reqGroupId'    => $groupId,
            'languageId'    => $languageId,
            'structure'     => $structured,
        ]);
    }

}

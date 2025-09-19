<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\ReqGroup;
use Illuminate\Http\Request;

class ReqGroupChildren
{
    public function __invoke(ReqGroup $group)
    {
        $id = $group->id;
        $reqGroup = ReqGroup::findOrFail($id);

        $children = $reqGroup->children;

        return view('admin.requirement.groups.children', [
                'requirementCategory' => $reqGroup,
                'requirementSources' => $children,
            ]
        );

    }

}

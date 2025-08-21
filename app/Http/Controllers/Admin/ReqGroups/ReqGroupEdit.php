<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\ReqGroup;
use Illuminate\Http\Request;
use App\Services\Requirements\SpcGroupService;

class ReqGroupEdit
{
    public function __invoke(Request $request, reqGroup $group)
    {
        return view('admin.requirement.groups.edit', [
            'reqGroup' => $group,
        ]);
    }
}

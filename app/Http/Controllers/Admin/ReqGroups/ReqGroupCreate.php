<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use Illuminate\Http\Request;
use App\Services\Requirements\SpcGroupService;

class ReqGroupCreate
{
    public function __invoke(Request $request, SpcGroupService $service)
    {
        return view('admin.requirement.groups.create');
    }
}

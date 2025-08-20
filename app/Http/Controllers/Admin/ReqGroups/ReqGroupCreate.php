<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use Illuminate\Http\Request;
use App\Services\Requirements\ReqGroupService;

class ReqGroupCreate
{
    public function __invoke(Request $request, ReqGroupService $service)
    {
        return view('admin.requirement.groups.create');
    }
}

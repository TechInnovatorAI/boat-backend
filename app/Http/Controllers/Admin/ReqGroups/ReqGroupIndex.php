<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use Illuminate\Http\Request;
use App\Services\Requirements\ReqGroupService;

class ReqGroupIndex
{
    public function __invoke(Request $request, ReqGroupService $service)
    {
        $requirementCategories = $service->getParentReqCategories();

        return view('admin.requirement.groups.index', [
            'requirementCategories' => $requirementCategories,
        ]);
    }
}

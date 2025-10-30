<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Services\Requirements\ReqGroupService;
use Illuminate\Http\Request;

class ReqGroupIndex
{
    public function __invoke(Request $request, ReqGroupService $service)
    {
        $reqGroups = $service->getParentReqCategories();

        return view('admin.requirement.groups.index', [
            'reqGroups' => $reqGroups,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpecificationCategory;
use App\Services\Specifications\SpcGroupService;
use Illuminate\Http\Request;

class SpcGroupParents
{
    public function __invoke(Request $request, SpcGroupService $service)
    {
        $spcGroups = $service->getParentSpcGroups();

        return view('admin.specification.groups.index', [
            'spcGroups' => $spcGroups,
        ]);
    }
}
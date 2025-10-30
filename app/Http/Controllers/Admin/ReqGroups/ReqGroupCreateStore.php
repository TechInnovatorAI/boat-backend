<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\ReqGroup;
use Illuminate\Http\Request;
use App\Services\Requirements\SpcGroupService;

class ReqGroupCreateStore
{
    public function __invoke(Request $request, ReqGroup $group)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        ReqGroup::create([
            'parent_id' => null,
            'name' => $request->name,
            'type' => 'Requirement',
            'can_select' => 0,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.group.index')
            ->with('status', 'Requirement Group successfully created.');

    }

}

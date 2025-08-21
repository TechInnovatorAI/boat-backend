<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\ReqGroup;
use Illuminate\Http\Request;
use App\Services\Requirements\SpcGroupService;

class ReqGroupEditUpdate
{
    public function __invoke(Request $request, ReqGroup $group)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        $group->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.group.index')
            ->with('status', 'Requirement Group successfully Updated');

    }

}

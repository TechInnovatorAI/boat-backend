<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupGrandchildCreateStore
{
    public function __invoke(Request $request, SpcGroup $group)
    {
        $request->validate([
            'parent_id' => 'required|exists:spc_groups,id',
            'name' => 'required|string',
            'type' => 'required|string',
            'description' => 'required|string',
            'can_select' => 'required|boolean',
        ]);

        SpcGroup::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'type' => $request->type,
            'can_select' => $request->can_select,
            'description' => $request->description,
        ]);

        return redirect()->route('specification.group.children', ['group' => $request->parent_id])
            ->with('status', 'Category successfully created');
    }
}

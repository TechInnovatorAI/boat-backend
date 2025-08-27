<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupChildEditUpdate
{
    public function __invoke(Request $request, SpcGroup $group)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        $group->update([
            'name' => $request->name,
            'description' => $request->description,
            'parent' => $group->parent_id
        ]);

        return redirect()->route('specification.group.children',['group' => $group->parent_id])
            ->with('status', 'Specification Group successfully Updated');

    }
}
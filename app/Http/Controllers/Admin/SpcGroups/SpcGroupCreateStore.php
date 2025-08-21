<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupCreateStore
{
    public function __invoke(Request $request, SpcGroup $group)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        SpcGroup::create([
            'parent_id' => null,
            'name' => $request->name,
            'type' => 'Specification',
            'can_select' => 0,
            'description' => $request->description,
        ]);

        return redirect()->route('specification.group.index')
            ->with('status', 'Specification Group successfully created.');

    }

}

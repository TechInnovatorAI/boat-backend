<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupEditUpdate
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
        ]);

        return redirect()->route('specification.group.index')
            ->with('status', 'Specification Group successfully Updated');

    }

}

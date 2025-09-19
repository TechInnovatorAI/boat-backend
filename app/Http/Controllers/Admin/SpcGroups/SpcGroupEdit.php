<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupEdit
{
    public function __invoke(Request $request, spcGroup $group)
    {
        return view('admin.specification.groups.edit', [
            'group' => $group,
        ]);
    }
}

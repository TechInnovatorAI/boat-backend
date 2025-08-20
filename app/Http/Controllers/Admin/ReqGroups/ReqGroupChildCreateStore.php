<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use Illuminate\Http\Request;

class ReqGroupChildCreateStore
{
    public function __invoke(Request $request, ReqGroup $group)
    {
        $request->validate([
            'parent_id' => 'required|exists:req_groups,id',
            'name' => 'required|string',
            'type' => 'required|string',
            'description' => 'required|string',
            'can_select' => 'required|boolean',
        ]);

        ReqGroup::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'type' => $request->type,
            'can_select' => $request->can_select,
            'description' => $request->description,
        ]);

        return redirect()->route('requirement.nodes.index', ['group' => $request->parent_id])
            ->with('status', 'Requirement category successfully created');
    }
}

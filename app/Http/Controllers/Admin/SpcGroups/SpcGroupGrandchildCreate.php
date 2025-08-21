<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupGrandchildCreate
{
    public function __invoke(SpcGroup $group, SpcGroup $group2)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.specification.groups.createGrandchild', [
            'group' => $group,
            'group2' => $group2,
            'groupType' => $group->type,
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }
}

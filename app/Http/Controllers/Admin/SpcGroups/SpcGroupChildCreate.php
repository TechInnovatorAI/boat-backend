<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\SpcGroup;
use Illuminate\Http\Request;

class SpcGroupChildCreate
{
    public function __invoke(SpcGroup $group)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.specification.groups.createChild', [
            'groupId' => $group->id,
            'groupType' => $group->type,
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }
}

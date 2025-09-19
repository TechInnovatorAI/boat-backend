<?php

namespace App\Http\Controllers\Admin\SpcGroups;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\SpcGroup;

class SpcGroupCreate
{
    public function __invoke(SpcGroup $group)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.specification.groups.create', [
        'spcGroupId' => $group->id,
        'spcGroupType' => $group->type,
        'languages' => $languages,
        'countries' => $countries,
        'companies' => $companies,
    ]);
    }
}

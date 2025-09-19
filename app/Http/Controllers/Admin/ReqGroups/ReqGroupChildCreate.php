<?php

namespace App\Http\Controllers\Admin\ReqGroups;

use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use Illuminate\Http\Request;

class ReqGroupChildCreate
{
    public function __invoke(ReqGroup $group)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.requirement.groups.createChild', [
            'reqGroupId' => $group->id,
            'reqGroupType' => $group->type,
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }
}

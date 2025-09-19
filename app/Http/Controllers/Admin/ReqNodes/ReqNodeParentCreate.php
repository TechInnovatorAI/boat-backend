<?php

namespace App\Http\Controllers\Admin\ReqNodes;
use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use App\Models\ReqNode;

class ReqNodeParentCreate
{
    public function __invoke(ReqGroup $group)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.requirement.nodes.createParent', compact('group'), [
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }
}
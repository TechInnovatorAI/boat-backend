<?php

namespace App\Http\Controllers\Admin\SpcNodes;
use App\Models\CatalogCompany;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\SpcGroup;

class SpcNodeParentCreate
{
    public function __invoke(SpcGroup $group)
    {
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();

        return view('admin.specification.nodes.createParent', compact('group'), [
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
        ]);
    }
}
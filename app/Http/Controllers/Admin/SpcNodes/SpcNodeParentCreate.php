<?php

namespace App\Http\Controllers\Admin\SpcNodes;
use App\Models\CatalogCompany;
use App\Models\CatalogItem;
use App\Models\CatalogType;
use App\Models\Country;
use App\Models\Language;
use App\Models\ReqGroup;
use App\Models\ReqNode;
use App\Models\SpcGroup;
use App\Models\SpcNodeType;

class SpcNodeParentCreate
{
    public function __invoke(SpcGroup $group)
    {
        $catalogItems = CatalogItem::all();
        $countries = Country::all();
        $languages = Language::all();
        $companies = CatalogCompany::all();
        $type = SpcNodeType::all();

        return view('admin.specification.nodes.createParent', compact('group'), [
            'languages' => $languages,
            'countries' => $countries,
            'companies' => $companies,
            'types' => $type,
            'catalogItems' => $catalogItems,
        ]);
    }
}
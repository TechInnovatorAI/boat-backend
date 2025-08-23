<?php

namespace App\Http\Controllers\Yacht\Web\Yacht;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\Country;
use App\Models\User;
use App\Models\YachtSystemNode;
use App\Models\Yacht;

class YachtCreate
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $companies = CatalogCompany::select('id', 'name')->get();
        $countries = Country::select('id', 'name')->get();

        $yachtMakes = CatalogMake::select('id', 'name')
            ->with(['models' => function ($query) {
                $query->select('id', 'make_id', 'name');
            }])->get();

        return view('yacht.create', compact(
            'companies',
            'countries',
            'yachtMakes'
        ));
    }
}
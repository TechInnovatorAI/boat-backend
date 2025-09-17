<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\Country;
use App\Models\User;
use App\Models\Yacht;
use App\Services\Catalog\CatalogMakeService;

class YachtCreate
{
    public function __invoke(User $User, Yacht $yacht, CatalogMakeService $makeService)
    {
        $countries = Country::select('id', 'name')->get();

        $yachtMakes = $makeService->getYachtMakes();

        return view('yacht.create', compact(
          //  'companies',
            'countries',
            'yachtMakes'
        ));
    }
}
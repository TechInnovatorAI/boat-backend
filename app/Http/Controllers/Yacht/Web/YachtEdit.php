<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\CatalogModel;
use App\Models\Country;
use App\Models\User;
use App\Models\Yacht;

class YachtEdit
{
    public function __invoke(User $user, Yacht $yacht)
    {
        $languageId = 1; // English language
        $userId = auth()->user()->id;
        $yachtMakes = CatalogMake::all();
        $yachtModels = CatalogModel::all();

        return view('yacht.edit', compact(
            'yacht',
            'userId',
            'yachtMakes',
            'yachtModels'
        ));
    }
}
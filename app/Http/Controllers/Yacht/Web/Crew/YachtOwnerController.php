<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\CatalogCompany;
use App\Models\CatalogMake;
use App\Models\CatalogModel;
use App\Models\Country;
use App\Models\YachtSystemNode;
use App\Models\Yacht;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class YachtOwnerController extends Controller
{
    public function showSystem($id)
    {

    }

    public function showCrew($id)
    {
        $languageId = 1; // English language
        $userId = auth()->id();
        $yacht = Yacht::select(['id', 'name'])->findOrFail($id);

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
            'crewList' => $yacht->yachtCrew->map(function ($crewList) {
                return [
                    'id' => optional($crewList->user)->id,
                    'name' => optional($crewList->user)->first_name,
                ];
            })->toArray(),
        ];

        $yachtObject = json_decode(json_encode($yachtData));

        return view('yacht.crew.show', [
            'yacht' => $yachtObject,
            'userId' => $userId,
        ]);
    }




}

<?php

namespace App\Http\Controllers\Yacht\Web;

use App\Models\User;
use App\Models\Yacht;
use App\Models\YachtSystemNode;

class YachtShow
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $languageId = 1; // English language
        $userId = auth()->id();

/*        $yacht2 = Yacht::with([
            'catalogItem.catalogModel.catalogMake.company',
            'yachtCrew', // calls crew list
        ])->findOrFail($yacht->id); */

        $yachtData = [
            'id' => $yacht->id,
            'name' => $yacht->name,
            'buildDate' => $yacht->build_date,
            'type' => $yacht->spcType?->name,
            'make' => $yacht->catalogModel?->make->name,
//            'make' => $yacht->catalogItem?->catalogModel?->catalogMake?->name,
            'model' => $yacht->catalogItem?->catalogModel?->name,
            'model2' => $yacht->catalogModel?->name,
            'itemName' => $yacht->catalogItem?->name,
            'manufacturer' => $yacht->catalogItem?->catalogModel?->catalogMake?->company?->name,
            'manufacturer2' => $yacht->catalogModel?->make?->company?->name,
            'country' => $yacht->country?->name,
            'crewList' => $yacht->yachtCrew->map(function ($crewList) {
                return [
                    'id' => optional($crewList->user)->id,
                    'name' => optional($crewList->user)->first_name,
                ];
            })->toArray(),
        ];

        $rootNodes = YachtSystemNode::with(['children.children.children', 'item'])
            ->where('yacht_id', $yacht->id)
            ->whereNull('parent_id')
            ->get();


        $yachtObject = json_decode(json_encode($yachtData));

        return view('yacht.show', [
            'yacht' => $yachtObject,
            'userId' => $userId,
            'rootNodes' => $rootNodes,
        ]);
    }
}
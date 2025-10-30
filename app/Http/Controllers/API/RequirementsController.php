<?php

namespace App\Http\Controllers\API;

use App\Models\ReqGroup;
use App\Services\ReqGroupService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Services\Requirements\SpecificationTreeService;

class RequirementsController extends Controller
{
    public function yachtRequirements(Request $request, ReqGroupService $service)
    {
//        $locale = $request->user()->locale ?? app()->getLocale();
 //       $locale = $request->get('lang', app()->getLocale());

//        $language = Language::where('short_name', strtolower($locale))->first();
  //      $languageId = $language ? $language->id : 1; // fallback to default language id

//        $requirementCategories = ReqGroup::orderBy('name', 'asc')->paginate(100);


       /* $requirementCategories = ReqGroup::with(['translations' => function ($query) use ($languageId) {
            $query->where('language_id', $languageId);
        }])->orderBy('name', 'asc')->paginate(100);*/

        $requirementCategories = $service->getParentReqCategories();

        return response()->json([
            'data' => $requirementCategories
        ]);
    }


    public function show(SpecificationTreeService $svc, int $requirementId)
    {
        $languageId = 1;
        return response()->json([
            'data' => $svc->treeForGroup($requirementId, $languageId)
        ]);
    }

    public function clauseRequirements(SpecificationTreeService $svc, int $nodeId)
    {
        $languageId = 1;
        return response()->json([
            'data' => $svc->clauseWithChildRequirements($nodeId, $languageId)
        ]);
    }
}



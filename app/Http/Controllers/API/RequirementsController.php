<?php

namespace App\Http\Controllers\API;

use App\Models\RequirementCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Language;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class RequirementsController extends Controller
{


    public function yachtRequirements(Request $request)
    {
//        $locale = $request->user()->locale ?? app()->getLocale();
        $locale = $request->get('lang', app()->getLocale());

        $language = Language::where('short_name', strtolower($locale))->first();
        $languageId = $language ? $language->id : 1; // fallback to default language id

//        $requirementCategories = RequirementCategory::orderBy('name', 'asc')->paginate(100);

        $requirementCategories = RequirementCategory::with(['translations' => function ($query) use ($languageId) {
            $query->where('language_id', $languageId);
        }])->orderBy('name', 'asc')->paginate(100);

        return response()->json([
            'data' => $requirementCategories
        ]);
    }
}



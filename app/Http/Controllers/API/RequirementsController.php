<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use App\Models\RequirementCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Result;
use App\Models\ResultMasterAssay;
use App\Models\MasterAssay;
use App\Models\AssayTemplate;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class RequirementsController extends Controller
{


    public function yachtRequirements(Request $request)
    {
        $requirementCategories = RequirementCategory::orderBy('name', 'asc')->paginate(100);

        return response()->json([
            'data' => $requirementCategories
        ]);
    }
}



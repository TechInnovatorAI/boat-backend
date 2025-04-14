<?php

namespace App\Http\Controllers\Requirements;

use App\Models\Regulation;
use App\Models\RegulationStructure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RegulationStructureController extends Controller
{
    public function all_sorted()
    {
        return RegulationStructure::orderBy('id', 'desc')->all();
    }
}
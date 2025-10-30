<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Result;
use App\Models\ResultMasterAssay;
use App\Models\DiagnosesIllness;
use App\Models\MasterAssay;
use App\Models\CatalogUom;
use App\Models\CatalogCompany;
use App\Models\LanguageText;
use App\Models\ProductCategory;
use App\Models\SubscriptionsHistory;
use App\Models\CatalogUomConversion;
use App\Models\UserSubscriptions;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserDashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        return view('user.dashboard.index');
    }
}

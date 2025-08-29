<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\Cache;

//test redis can be deleted
class DashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $req)
    {

        $user['user_count'] = User::count();
        $user['result_count'] = Result::count();
        $user['result_master_assay_count'] = ResultMasterAssay::count();
        $user['result_descriptions_count'] = LanguageText::where('type', 'AssayItemTemplate')->count();

        $user['product_count'] = Product::count();
        $user['brand_count'] = Brand::count();
        $user['company_count'] = CatalogCompany::count();
        $user['product_categories_count'] = ProductCategory::count();

        $user['illness_count'] = DiagnosesIllness::count();
        $user['assay_count'] = MasterAssay::count();
        $user['unit_count'] = CatalogUom::count();
        $user['unit_conversion_count'] = CatalogUomConversion::count();

        $user['user_subscriptions_count'] = UserSubscriptions::count();
        $user['subscriptions_history_count'] = SubscriptionsHistory::count();

        return view('admin.dashboard.index', $user);
    }
}

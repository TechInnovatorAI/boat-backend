<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use App\Models\MasterProduct;
use App\Models\Product;
use App\Models\Brand;
use App\Models\AssayTemplate;
use App\Models\AssayTemplateUnit;
use App\Models\AssayItemTemplate;
use App\Models\AssayItemTemplateUnit;
use App\Models\CatalogUom;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\MasterAssay;
use Illuminate\Support\Facades\Validator;
use App\Models\ActionLog;
use App\Models\Affiliate;
use App\Models\ProductAffiliate;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Product List Page.
     */
    public function index(Request $request)
    {

        //    if ($request->ajax() and $request->isMethod('get')) {

        $data = $request->all();
        // $conditions = [];
        $value = '';
        if (isset($value) and !empty($data['search']['value'])) {
            $value = $data['search']['value'];
        }

        // Pagination Parameters
        $datatable = new DataTableHelper();
        $params = $datatable->paginateParams($data);

        // $data['data'] = Product::select('products.id', 'products.*')->where($conditions)
        // 	->join('brands', 'products.brand_id', '=', 'brands.id')
        // 	->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
        // 	->with('brand', 'product_category')
        // 	->orderBy($params['orderColumn'], $params['orderDirection'])
        // 	->limit($params['perpage'])->offset($params['offset'])->get();

        $data['data'] = MasterProduct::select('master_products.current_version_id', 'products.*', 'product_categories.name as product_category_name', 'brands.name as brand_name')
            ->join('products', 'master_products.current_version_id', '=', 'products.id')
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->orderBy($params['orderColumn'], $params['orderDirection'])
            ->limit($params['perpage'])->offset($params['offset'])
            ->where(function ($query) use ($value) {
                $query->where('products.name', 'like', "%{$value}%");
            })
            ->get();

        $data['recordsFiltered'] = $data['recordsTotal'] = MasterProduct::select('master_products.current_version_id', 'products.*', 'product_categories.name as product_category_name', 'brands.name as brand_name')
            ->join('products', 'master_products.current_version_id', '=', 'products.id')
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->where(function ($query) use ($value) {
                $query->where('products.name', 'like', "%{$value}%");
            })
            ->count();

        $data['offset'] = $params['offset'];

        return response($data, 200, []);
        //  }

        $data['allProducts'] = Product::with('brand')->get();
        $data['brands'] = Brand::pluck('name', 'id');
        $data['product_categories'] = ProductCategory::pluck('name', 'id');

        // return product index page
        return view('product.index', $data);
    }

    /**
     *  Product Store.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'version' => 'required',
                'product_category_id' => 'required',
                'brand_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            // $brandExists = Product::where([['name', $request->name]])->count();

            // if ($brandExists > 0) {
            // 	return response()->json(['error' => $request->name . ' product already exist!'], 200);
            // }

            $masterProduct = new MasterProduct();
            $masterProduct->save();

            $product = new Product();
            $product->name = $data['name'];
            $product->version = $data['version'];
            $product->master_product_id = $masterProduct->id;
            $product->brand_id = $data['brand_id'];
            $product->product_category_id = $data['product_category_id'];
            $product->created_by = Auth::user()->id;
            $firstSave = $product->save();

            $masterProduct->current_version_id = $product->id;
            $secondSave = $masterProduct->save();

            $this->cloneAssay($product, $data['clone_id']);

            if ($secondSave) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $masterProduct->id,
                    'entityType' => 'productTemplate',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New product added with id ' . $masterProduct->id,
                ]);

                return response()->json(['msg' => 'Product added successfully!'], 200);
            }
        }
    }

    /**
     *  Product Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'version' => 'required',
                'product_category_id' => 'required',
                'masterProductId' => 'required',
                'brand_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            // $productExists = Product::where([['name', $request->name]])->where('id', '!=', $id)->count();

            // if ($productExists > 0) {
            // 	return response()->json(['error' => $request->name . ' product name already exist!'], 200);
            // }

            $productVersionExists = Product::where([['version', $request->version]])
                ->where('id', '!=', $id)
                ->where('master_product_id', '=', $request->masterProductId)
                ->count();

            if ($productVersionExists > 0) {
                return response()->json(['error' => $request->version . ' product version already exist!'], 200);
            }

            $product = Product::find($id);
            $product->name = $data['name'];
            $product->version = $data['version'];
            $product->brand_id = $data['brand_id'];
            $product->product_category_id = $data['product_category_id'];
            $update = $product->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'productTemplate',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Product template id ' . $id . ' updated',
                ]);

                $product = Product::where('id', $product->id)->with('brand.company', 'product_category')->first();
                return response()->json(['msg' => 'Product updated successfully!', 'data' => $product], 200);
            }
        }

        $data['product'] = Product::find($id);

        $masterProductId = $data['product']['master_product_id'];
        $masterProductData = MasterProduct::find($masterProductId);

        $data['allProducts'] = Product::with('brand')->get();
        $data['brands'] = Brand::pluck('name', 'id');
        $data['affiliates'] = Affiliate::pluck('name', 'id');
        $data['product_categories'] = ProductCategory::pluck('name', 'id');
        $data['currentProductVersion'] = $masterProductData->current_version_id;
        $data['productVersions'] = Product::where('master_product_id', $masterProductData->id)->get();
        $data['productVersionsLast'] = Product::where('master_product_id', $masterProductData->id)->get('version')->last();
        $data['master_assays'] = MasterAssay::pluck('name', 'id');
        $data['units'] = CatalogUom::pluck('name', 'id');
        $mAssays = AssayTemplate::with('assayItemTemplates')->where('product_id', $id)->get();

        $count = [];
        foreach ($mAssays as $key => $mAssay) {
            $count[] = count($mAssay->assayItemTemplates);
        }
        $data['count'] = !empty($count) ? max($count) : 0;
        $data['logs'] = ActionLog::with('user')->where('entityType', 'productTemplate')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('product.manage', $data);
    }

    public function storeVersion(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'version' => 'required',
                'brand_id' => 'required',
                'master_product_id' => 'required',
                'product_category_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            // $brandExists = Brand::where([['name', $request->name]])->count();

            // if ($brandExists > 0) {
            // 	return response()->json(['error' => $request->name . ' product already exist!'], 200);
            // }

            $product = new Product();
            $product->name = $data['name'];
            $product->version = $data['version'];
            $product->master_product_id = $data['master_product_id'];
            $product->brand_id = $data['brand_id'];
            $product->product_category_id = $data['product_category_id'];
            $product->created_by = Auth::user()->id;
            $clonedProduct = $product->save();

            $this->cloneAssay($product, $data['clone_id']);

            if ($clonedProduct) {
                return response()->json(['msg' => 'Version product added successfully!', 'data' => $product, 'status' => true], 200);
            } else {
                return response()->json(['msg' => 'Version product fail!', 'status' => false], 200);
            }
        }
    }

    public function affiliate(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'product_id' => 'required',
                'affiliate_id' => 'required',
                'url' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $affiliateProduct = new ProductAffiliate();
            $affiliateProduct->product_id = $data['product_id'];
            $affiliateProduct->affiliate_id = $data['affiliate_id'];
            $affiliateProduct->url = $data['url'];
            $saveAffiliateProduct = $affiliateProduct->save();

            if ($saveAffiliateProduct) {
                return response()->json(['msg' => 'Affiliate added successfully!', 'data' => $saveAffiliateProduct, 'status' => true], 200);
            } else {
                return response()->json(['msg' => 'Affiliate fail!', 'status' => false], 200);
            }
        }
    }

    public function cloneAssay($product, $cloneId)
    {
        $allAssayTemplates = AssayTemplate::where('product_id', $cloneId)->get();

        foreach ($allAssayTemplates as $assayTemplate) {
            $allAssayTemplatesUnits = AssayTemplateUnit::where('assay_template_id', $assayTemplate->id)->get();

            $newAssayTemplate = $assayTemplate->replicate();
            $newAssayTemplate->product_id = $product->id;
            $newAssayTemplate->save();

            $arrAssayTemplateUnits = array();

            foreach ($allAssayTemplatesUnits as $assayTemplateUnit) {
                $newAssayTemplateUnit = $assayTemplateUnit->replicate();
                $newAssayTemplateUnit->assay_template_id = $newAssayTemplate->id;
                $newAssayTemplateUnit->save();
                $arrAssayTemplateUnits[$assayTemplateUnit->id] = $newAssayTemplateUnit->id;
            }

            $allAssayItemTemplates = AssayItemTemplate::where('assay_template_id', $assayTemplate->id)->get();

            foreach ($allAssayItemTemplates as $assayItemTemplate) {
                $allAssayItemTemplatesUnits = AssayItemTemplateUnit::where('assay_item_template_id', $assayItemTemplate->id)->get();

                $newAssayItemTemplate = $assayItemTemplate->replicate();
                $newAssayItemTemplate->assay_template_id = $newAssayTemplate->id;
                $newAssayItemTemplate->save();

                foreach ($allAssayItemTemplatesUnits as $assayItemTemplateUnit) {
                    $newAssayItemTemplateUnit = $assayItemTemplateUnit->replicate();
                    $newAssayItemTemplateUnit->assay_item_template_id = $newAssayItemTemplate->id;
                    // $newAssayItemTemplateUnit->assay_template_unit_id =
                    // 	array_key_exists($assayItemTemplateUnit->assay_template_unit_id, $arrAssayTemplateUnits) ?
                    // 	$arrAssayTemplateUnits[$assayItemTemplateUnit->assay_template_unit_id] :
                    // 	0;
                    $newAssayItemTemplateUnit->save();
                }
            }
        }
    }

    public function preview($id)
    {
        $data['assays'] = AssayTemplate::with('assayItemTemplates')->where('product_id', $id)->get();
        return view('product.preview', $data);
    }

    /**
     *  Product Approve.
     */
    public function approve(Request $request, $id)
    {
        $product = Product::find($id);
        $product->approved_by = Auth::user()->id;
        $product->approval_status = 1;
        $approved = $product->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'productTemplate',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Product template id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Product approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Product Unapprove.
     */
    public function unapprove(Request $request, $id)
    {
        $product = Product::find($id);
        $product->approved_by = 0;
        $product->approval_status = 0;
        $unapproved = $product->save();

        if ($unapproved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'productTemplate',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Product template id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Product unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    public function activate(Request $request, $id)
    {
        $product = Product::find($id);

        $masterProduct = MasterProduct::find($product->master_product_id);
        $masterProduct->current_version_id = $id;

        $activated = $masterProduct->save();

        if ($activated) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'productTemplate',
                'actionType' => 'activate',
                'value' => '0',
                'details' => 'Product template id ' . $id . ' activated',
            ]);

            return response([
                'status' => true,
                'msg' => 'Product activated successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Product Progress.
     */
    public function progress()
    {
        $data['masterProducts'] = MasterProduct::get();
        $data['products'] = Product::with('assayTemplates')->get();

        $masterAssays = MasterAssay::get();

        $allMasterAssays = [];
        foreach ($masterAssays as $masterAssayItem) {
            $allMasterAssays[] = AssayTemplate::where('master_assay_id', $masterAssayItem->id)->with('itemUnits')->get()->toArray();
        }

        $unitAssayArr = [];
        foreach ($allMasterAssays as $masterAssayList) {
            $unitsArr = [];
            foreach ($masterAssayList as $masterAssayListItem) {
                foreach ($masterAssayListItem['item_units'] as $itemUnit) {
                    $unitsArr[] = $itemUnit['id'];
                }
            }

            if (count($masterAssayList)) {
                $obj = (object)[];
                $obj->masterAssayId = $masterAssayList[0]['master_assay_id'];
                $obj->units = array_unique($unitsArr);

                $unitAssayArr[] = $obj;
            }
        }

        $data['unitAssayArr'] = $unitAssayArr;

        return view('product.progress', $data);
    }

    /**
     *  Product Version Assay List.
     */
    public function productVersionAssayList(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            // $conditions = [];
            $value = '';
            if (isset($value) and !empty($data['search']['value'])) {
                $value = $data['search']['value'];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);

            $data['data'] = AssayTemplate::select('assay_templates.*', 'products.name as product_name', 'products.version as product_version', 'master_assays.name as master_assay_name', 'brands.name as brand_name')
                ->join('master_assays', 'assay_templates.master_assay_id', '=', 'master_assays.id')
                ->join('products', 'assay_templates.product_id', '=', 'products.id')
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                // ->join('assay_item_templates', 'assay_templates.id', '=', 'assay_item_templates.assay_template_id')
                // ->join('assay_item_template_units', 'assay_item_templates.id', '=', 'assay_item_template_units.assay_item_template_id')
                ->orderBy($params['orderColumn'], $params['orderDirection'])
                ->limit($params['perpage'])->offset($params['offset'])
                ->where(function ($query) use ($value) {
                    $query->where('master_assays.name', 'like', "%{$value}%");
                })
                ->get();

            $data['recordsFiltered'] = AssayTemplate::select('assay_templates.*', 'products.name as product_name', 'products.version as product_version', 'master_assays.name as master_assay_name', 'brands.name as brand_name')
                ->join('master_assays', 'assay_templates.master_assay_id', '=', 'master_assays.id')
                ->join('products', 'assay_templates.product_id', '=', 'products.id')
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->where(function ($query) use ($value) {
                    $query->where('master_assays.name', 'like', "%{$value}%");
                })->count();

            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        $data['allProducts'] = Product::with('brand')->get();
        $data['brands'] = Brand::pluck('name', 'id');
        $data['product_categories'] = ProductCategory::pluck('name', 'id');

        return view('product.productVersionAssay', $data);
    }
}

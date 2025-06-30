<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use App\Models\Product;
use App\Models\Brand;
use App\Models\CatalogCompany;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\ActionLog;

class ProductCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  ProductCategory List Page.
     */
    public function index(Request $request)
    {
        $data = array();
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            if (isset($data['search']['value']) and !empty($data['search']['value'])) {
                $conditions = [['name', 'like', "%{$data['search']['value']}%"]];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = ProductCategory::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = ProductCategory::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
        return view('productCategory.list', $data);
    }

    /**
     *  ProductCategory Store.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'description' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $productCategoryExists = ProductCategory::where([['name', 'LIKE', '%' . $request->name . '%']])->count();

            if ($productCategoryExists > 0) {
                return response()->json(['error' => $request->name . ' product category already exist!'], 200);
            }
            $productCategory = new ProductCategory();
            $productCategory->name = $data['name'];
            $productCategory->description = $data['description'];

            if ($productCategory->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $productCategory->id,
                    'entityType' => 'productCategory',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New product category added with id ' . $productCategory->id,
                ]);

                return response()->json(['msg' => 'Product category added successfully!'], 200);
            }
        }
    }

    /**
     *  ProductCategory Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->ajax() && isset($request->columns)) {
            $data = $request->all();
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = Product::where('product_category_id', $id)->with('brand.company')->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Product::where('product_category_id', $id)->count();
            $data['offset'] = $params['offset'];
            return response($data, 200, []);
        }
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'description' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $pcExists = ProductCategory::where([['name', 'LIKE', '%' . $request->name . '%']])->where('id', '!=', $id)->count();
            if ($pcExists > 0) {
                return response()->json(['error' => $request->name . ' product category already exist!'], 200);
            }
            $pc = ProductCategory::find($id);
            $pc->name = $data['name'];
            $pc->description = $data['description'];
            $update = $pc->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'productCategory',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Product category id ' . $id . ' updated',
                ]);

                $pc = ProductCategory::where('id', $pc->id)->first();
                return response()->json(['msg' => 'Product cateogry updated successfully!', 'data' => $pc], 200);
            }
        }

        $data['productCategory'] = ProductCategory::find($id);
        $data['logs'] = ActionLog::with('user')->where('entityType', 'productCategory')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('productCategory.manage', $data);
    }

    public function approve(Request $request, $id)
    {
        $productCategory = ProductCategory::find($id);
        $productCategory->approved_by = Auth::user()->id;
        $productCategory->approval_status = 1;
        $approved = $productCategory->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'productCategory',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Product category id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Product Category approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    public function unapprove(Request $request, $id)
    {
        $productCategory = ProductCategory::find($id);
        $productCategory->approved_by = 0;
        $productCategory->approval_status = 0;
        $approved = $productCategory->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'productCategory',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Product category id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Product Category unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

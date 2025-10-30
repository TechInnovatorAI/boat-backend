<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\Brand;
use App\Models\CatalogCompany;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\ActionLog;

class BrandController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Brand List Page.
     */
    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            if (isset($data['search']['value']) and !empty($data['search']['value'])) {
                $conditions = [['name', 'like', "%{$data['search']['value']}%"]];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = Brand::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Brand::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
        $data['companies'] = CatalogCompany::pluck('name', 'id');
        $data['user_id'] = auth()->user()->id;

        return view('brand.index', $data);
    }

    /**
     *  Brand Approve.
     */
    public function approve(Request $request, $id)
    {
        $brand = Brand::find($id);
        $brand->approved_by = Auth::user()->id;
        $brand->approval_status = 1;
        $approved = $brand->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'brand',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Brand id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Brand approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Brand Unapprove.
     */
    public function unapprove(Request $request, $id)
    {
        $brand = Brand::find($id);
        $brand->approved_by = 0;
        $brand->approval_status = 0;
        $approved = $brand->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'brand',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Brand id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Brand unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Brand Store.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'company_id' => 'required',
                'name' => 'required',
                'description' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator], 200);
            }
            $brandExists = Brand::where([['status', 1], ['name', 'LIKE', '%' . $request->name . '%']])->count();

            if ($brandExists > 0) {
                return response()->json(['error' => $request->name . ' Brand already exist!'], 200);
            }
            $brand = new Brand();
            $brand->name = $data['name'];
            $brand->description = $data['description'];
            $brand->company_id = $data['company_id'];
            $brand->created_by = Auth::user()->id;
            $brand->approval_status = 0;
            $brand->url = $data['url'];
            $brand->approved_by = Auth::user()->id;

            if ($brand->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $brand->id,
                    'entityType' => 'brand',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New brand added with id ' . $brand->id,
                ]);

                return response()->json(['msg' => 'Brand added successfully!'], 200);
            }
        }
    }

    /**
     *  Brand Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->ajax() && isset($request->columns)) {
            $data = $request->all();
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = Product::where('brand_id', $id)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Product::where('brand_id', $id)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        if ($request->isMethod('post')) {
            $input = $request->all();
            $validator = Validator::make($input, [
                'company_id' => 'required',
                'name' => 'required',
                'description' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator], 200);
            }

            $brandExists = Brand::where([['status', 1], ['name', 'LIKE', '%' . $request->name . '%'], ['id', '<>', $id]])->count();

            if ($brandExists > 0) {
                return response()->json(['error' => $request->name . ' Brand already exist!'], 200);
            }

            $brand = Brand::find($id);
            $brand->name = $request->name;
            $brand->description = $request->description;
            $brand->company_id = $request->company_id;
            $brand->url = $request->url;
            $update = $brand->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'brand',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Brand id ' . $id . ' updated',
                ]);

                $brand = Brand::where('id', $brand->id)->with('company')->first();
                return response()->json(['msg' => 'Brand updated successfully!', 'data' => $brand], 200);
            }
        }

        $data['brand'] = Brand::where('id', $id)->with('company')->first();
        $data['companies'] = CatalogCompany::pluck('name', 'id');
        $data['products'] = Product::where('brand_id', $id)->get();
        $data['logs'] = ActionLog::with('user')->where('entityType', 'brand')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('brand.manage', $data);
    }
}

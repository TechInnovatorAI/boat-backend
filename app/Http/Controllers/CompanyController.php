<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\CatalogCompany;
use App\Models\Brand;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ActionLog;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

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
            $data['data'] = CatalogCompany::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = CatalogCompany::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        $data['user_id'] = auth()->user()->id;

//        $companies = CatalogCompany::orderBy('name')->get();

        $companies = CatalogCompany::with('primaryEmail')
            ->orderBy('name')
            ->get();

        return view('admin.company.index', compact('companies'));
    }

    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'website' => 'required',
                'address' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $companyExists = CatalogCompany::where([['name', $request->name]])->count();

            if ($companyExists > 0) {
                return response()->json(['error' => $request->name . ' company already exist!'], 200);
            }
            $company = new CatalogCompany();
            $company->name = $data['name'];
            $company->website = $data['website'];
            $company->address = $data['address'];

            if ($company->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $company->id,
                    'entityType' => 'company',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New company added with id ' . $company->id,
                ]);

                return response()->json(['msg' => 'Company added successfully!'], 200);
            }
        }
    }


    public function show(Request $request, $companyId)
    {
        $company = CatalogCompany::find($companyId);
        return view('admin.company.show', compact('company'));
    }

    public function manage(Request $request, $id)
    {
        if ($request->ajax() && isset($request->columns)) {
            $data = $request->all();
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = Brand::where('company_id', $id)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Brand::where('company_id', $id)->count();
            $data['offset'] = $params['offset'];
            return response($data, 200, []);
        }
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'website' => 'required',
                'address' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $companyExists = CatalogCompany::where([['name', $request->name]])->where('id', '!=', $id)->count();
            if ($companyExists > 0) {
                return response()->json(['error' => $request->name . ' company already exist!'], 200);
            }
            $company = CatalogCompany::find($id);
            $company->name = $data['name'];
            $company->website = $data['website'];
            $company->address = $data['address'];
            $update = $company->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'company',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Company id ' . $id . ' updated',
                ]);

                $company = CatalogCompany::where('id', $company->id)->first();
                return response()->json(['msg' => 'Company updated successfully!', 'data' => $company], 200);
            }
        }

        $data['company'] = CatalogCompany::find($id);
        $data['logs'] = ActionLog::with('user')->where('entityType', 'company')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('company.manage', $data);
    }


    public function approve(Request $request, $id)
    {
        $company = CatalogCompany::find($id);
        $company->approved_by = Auth::user()->id;
        $company->approval_status = 1;
        $approved = $company->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'company',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Company id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Company approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Company Unapprove.
     */
    public function unapprove(Request $request, $id)
    {
        $company = CatalogCompany::find($id);
        $company->approved_by = 0;
        $company->approval_status = 0;
        $unapproved = $company->save();

        if ($unapproved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'company',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Company id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Company unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

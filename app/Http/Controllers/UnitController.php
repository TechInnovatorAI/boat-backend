<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\CatalogUom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Models\ActionLog;

class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Unit List Page.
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
            $data['data'] = CatalogUom::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = CatalogUom::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
        return view('unit.index');
    }

    /**
     *  Unit Store .
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'system' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $unitExists = CatalogUom::where([['name', $request->name]])->count();

            if ($unitExists > 0) {
                return response()->json(['error' => $request->name . ' unit already exist!'], 200);
            }
            $unit = new CatalogUom();
            $unit->name = $data['name'];
            $unit->system = $data['system'];
            $unit->description = $data['description'];

            if ($unit->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $unit->id,
                    'entityType' => 'unitOfMeasure',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New unit of measure added with id ' . $unit->id,
                ]);

                return response()->json(['msg' => 'Unit added successfully!'], 200);
            }
        }
    }

    /**
     *  Unit Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'system' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $unitExists = CatalogUom::where([['name', $request->name]])->where('id', '!=', $id)->count();
            if ($unitExists > 0) {
                return response()->json(['error' => $request->name . ' unit already exist!'], 200);
            }
            $unit = CatalogUom::find($id);
            $unit->name = $data['name'];
            $unit->system = $data['system'];
            $unit->description = $data['description'];
            $update = $unit->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'unitOfMeasure',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Unit of measure id ' . $id . ' updated',
                ]);

                $unit = CatalogUom::where('id', $id)->first();
                return response()->json(['msg' => 'Unit updated successfully!', 'data' => $unit], 200);
            }
        }

        $data['unit'] = CatalogUom::find($id);
        $data['logs'] = ActionLog::with('user')->where('entityType', 'unitOfMeasure')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('unit.manage', $data);
    }

    public function approve(Request $request, $id)
    {
        $unit = CatalogUom::find($id);
        $unit->approved_by = Auth::user()->id;
        $unit->approval_status = 1;
        $approved = $unit->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'unitOfMeasure',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Unit of measure id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Unit approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    public function unapprove(Request $request, $id)
    {
        $unit = CatalogUom::find($id);
        $unit->approved_by = 0;
        $unit->approval_status = 0;
        $approved = $unit->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'unitOfMeasure',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Unit of measure id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Unit unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

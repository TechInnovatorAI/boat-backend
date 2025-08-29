<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\CatalogUomConversion;
use App\Models\CatalogUom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Models\ActionLog;

class UnitConversionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Unit Conversion List Page.
     */
    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            if (isset($data['search']['value']) and !empty($data['search']['value'])) {
                $conditions = [['unit_id_from', 'like', "%{$data['search']['value']}%"]];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = CatalogUomConversion::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = CatalogUomConversion::where($conditions)->count();
            $data['offset'] = $params['offset'];

            foreach ($data['data'] as $item) {
                $item['unit_name_from'] = CatalogUom::find($item->unit_id_from)->name;
                $item['unit_name_to'] = CatalogUom::find($item->unit_id_to)->name;
            }

            return response($data, 200, []);
        }

        $data['units'] = CatalogUom::get();
        return view('admin.unit-conversion.index', $data);
    }


    /**
     *  Unit Conversion List Page.
     */
    public function getUnitConversionFrom(Request $request, $id)
    {
        return CatalogUomConversion::where('unit_id_from', $id)->get();
    }

    /**
     *  Unit Conversion Store .
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'unit_id_from' => 'required',
                'conversion_factor' => 'required',
                'unit_id_to' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $unitExists = CatalogUomConversion::where([['unit_id_from', $request->unit_id_from], ['unit_id_to', $request->unit_id_to]])->count();

            if ($request->unit_id_from === $request->unit_id_to) {
                return response()->json(['error' => 'Cannot have the same unit in conversion!'], 200);
            }

            if ($unitExists > 0) {
                return response()->json(['error' => 'Unit conversion already exist!'], 200);
            }

            $unit = new CatalogUomConversion();
            $unit->unit_id_from = $data['unit_id_from'];
            $unit->conversion_factor = $data['conversion_factor'];
            $unit->unit_id_to = $data['unit_id_to'];

            if ($unit->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $unit->id,
                    'entityType' => 'unitOfMeasureConversion',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New unit of measure conversion added with id ' . $unit->id,
                ]);

                return response()->json(['msg' => 'Unit conversion added successfully!'], 200);
            }
        }
    }

    /**
     *  Unit Conversion Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'unit_id_from' => 'required',
                'conversion_factor' => 'required',
                'unit_id_to' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $unitExists = CatalogUomConversion::where([['unit_id_from', $request->unit_id_from], ['unit_id_to', $request->unit_id_to]])->where('id', '!=', $id)->count();

            if ($request->unit_id_from === $request->unit_id_to) {
                return response()->json(['error' => 'Cannot have the same unit in conversion!'], 200);
            }

            if ($unitExists > 0) {
                return response()->json(['error' => 'Unit conversion already exist!'], 200);
            }

            $unit = CatalogUomConversion::find($id);
            $unit->unit_id_from = $data['unit_id_from'];
            $unit->conversion_factor = $data['conversion_factor'];
            $unit->unit_id_to = $data['unit_id_to'];
            $update = $unit->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'unitOfMeasureConversion',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Unit of measure conversion id ' . $id . ' updated',
                ]);

                $currentUnitConversion = CatalogUomConversion::find($id);
                $currentUnitConversion['unit_name_from'] = CatalogUom::find($currentUnitConversion->unit_id_from)->name;
                $currentUnitConversion['unit_name_to'] = CatalogUom::find($currentUnitConversion->unit_id_to)->name;
                return response()->json(['msg' => 'Unit conversion updated successfully!', 'data' => $currentUnitConversion], 200);
            }
        }

        $currentUnitConversion = CatalogUomConversion::find($id);
        $data['unit_name_from'] = CatalogUom::find($currentUnitConversion->unit_id_from)->name;
        $data['unit_name_to'] = CatalogUom::find($currentUnitConversion->unit_id_to)->name;
        $data['unit_conversion'] = CatalogUomConversion::find($id);
        $data['units'] = CatalogUom::get();
        $data['logs'] = ActionLog::with('user')->where('entityType', 'unitOfMeasureConversion')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('unit-conversion.manage', $data);
    }

    public function approve(Request $request, $id)
    {
        $unitConversion = CatalogUomConversion::find($id);
        $unitConversion->approved_by = Auth::user()->id;
        $unitConversion->approval_status = 1;
        $approved = $unitConversion->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'unitOfMeasureConversion',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Unit of measure conversion id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Unit Conversion approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    public function unapprove(Request $request, $id)
    {
        $unitConversion = CatalogUomConversion::find($id);
        $unitConversion->approved_by = 0;
        $unitConversion->approval_status = 0;
        $approved = $unitConversion->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'unitOfMeasureConversion',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Unit of measure conversion id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Unit Conversion unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

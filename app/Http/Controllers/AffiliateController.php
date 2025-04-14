<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\Affiliate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ActionLog;
use App\Models\Region;
use App\Models\Subregion;
use App\Models\Country;

class AffiliateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Affiliate List Page.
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
            $data['data'] = Affiliate::where($conditions)
                ->orderBy($params['orderColumn'], $params['orderDirection'])
                ->limit($params['perpage'])
                ->offset($params['offset'])
                ->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Affiliate::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        $data['user_id'] = auth()->user()->id;

        return view('admin.affiliate.index', $data);
    }

    /**
     *  Affiliate Store.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $affiliateExists = Affiliate::where([['name', $request->name]])->count();

            if ($affiliateExists > 0) {
                return response()->json(['error' => $request->name . ' affiliate already exist!'], 200);
            }
            $affiliate = new Affiliate();
            $affiliate->name = $data['name'];

            if ($affiliate->save()) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $affiliate->id,
                    'entityType' => 'affiliate',
                    'actionType' => 'add',
                    'value' => $data['name'],
                    'details' => 'New affiliate added with id ' . $affiliate->id,
                ]);

                return response()->json(['msg' => 'Affiliate added successfully!'], 200);
            }
        }
    }

    /**
     *  Affiliate Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'name' => 'required',
                'countryIds' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $affiliateExists = Affiliate::where([['name', $request->name]])->where('id', '!=', $id)->count();
            if ($affiliateExists > 0) {
                return response()->json(['error' => $request->name . ' affiliate already exist!'], 200);
            }
            $affiliate = Affiliate::find($id);
            $affiliate->name = $data['name'];
            $affiliate->countries = array_map('intval', $data['countryIds']);
            $update = $affiliate->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'affiliate',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Affiliate id ' . $id . ' updated',
                ]);

                $affiliate = Affiliate::where('id', $affiliate->id)->first();
                return response()->json(['msg' => 'Affiliate updated successfully!', 'data' => $affiliate, 'status' => true], 200);
            }
        }

        $currentAffiliate = Affiliate::find($id);
        $data['affiliate'] = $currentAffiliate;
        $data['regions'] = Region::pluck('name', 'id');
        $data['subregions'] = Subregion::pluck('name', 'id');
        $data['countries'] = Country::with('subregion', 'region')->orderBy('region')->orderBy('subregion')->get();


        $newData = [];
        foreach ($data['countries'] as $countryKey => $countryValue) {
            $arr = [];
            if (isset($newData[$countryValue->region][$countryValue->subregion])) {
                $arr = $newData[$countryValue->region][$countryValue->subregion];
            }

            $countryValue->isSelected = in_array($countryValue->id, json_decode(isset($currentAffiliate['countries']) ? $currentAffiliate['countries'] : '[]'));
            $newData[$countryValue->region][$countryValue->subregion] = array_merge($arr, [$countryValue]);
        }

        $data['newData'] = $newData;

        $data['logs'] = ActionLog::with('user')->where('entityType', 'affiliate')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('affiliate.view', $data);
    }

    /**
     *  Affiliate Approve.
     */
    public function approve(Request $request, $id)
    {
        $affiliate = Affiliate::find($id);
        $affiliate->approved_by = Auth::user()->id;
        $affiliate->approval_status = 1;
        $approved = $affiliate->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'affiliate',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Affiliate id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Affiliate approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Affiliate Unapprove.
     */
    public function unapprove(Request $request, $id)
    {
        $affiliate = Affiliate::find($id);
        $affiliate->approved_by = 0;
        $affiliate->approval_status = 0;
        $unapproved = $affiliate->save();

        if ($unapproved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'affiliate',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Affiliate id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Affiliate unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

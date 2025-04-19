<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\AppVersion;
use Illuminate\Support\Facades\Validator;

class AppVersionController extends Controller
{
    /**
     *  App Version List Page.
     */
    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            if (isset($data['search']['value']) and !empty($data['search']['value'])) {
                $conditions = [['version', 'like', "%{$data['search']['value']}%"]];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = AppVersion::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = AppVersion::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
        return view('admin.appVersion.index');
    }

    /**
     *  AppVersion Store .
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'version' => 'required',
                'type' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $versionExists = AppVersion::where([['version', $request->version], ['type', $request->type]])->count();

            if ($versionExists > 0) {
                return response()->json(['error' => $request->version . ' (' . $request->type . ') version already exist!'], 200);
            }

            $version = new AppVersion();
            $version->version = $data['version'];
            $version->type = $data['type'];
            $version->default = $data['defaultVersion'];
            $version->release_notes = $data['releaseNotes'];

            if ($version->save()) {
                return response()->json(['msg' => 'App Version added successfully!'], 200);
            }
        }
    }

    /**
     *  AppVersion Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'version' => 'required',
                'type' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }

            $versionExists = AppVersion::where([['version', $request->version], ['type', $request->type]])->where('id', '!=', $id)->count();

            if ($versionExists > 0) {
                return response()->json(['error' => $request->version . ' (' . $request->type . ') version already exist!'], 200);
            }

            $version = AppVersion::find($id);
            $version->version = $data['version'];
            $version->type = $data['type'];
            $version->default = $data['defaultVersion'];
            $version->release_notes = $data['releaseNotes'];
            $update = $version->save();

            if ($update) {
                $version = AppVersion::where('id', $id)->first();
                return response()->json(['msg' => 'App Version updated successfully!', 'data' => $version], 200);
            }
        }
        $data['version'] = AppVersion::find($id);
        return view('appVersion.manage', $data);
    }
}

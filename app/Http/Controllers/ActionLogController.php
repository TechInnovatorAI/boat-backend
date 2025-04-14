<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\ActionLog;
use Illuminate\Support\Facades\Validator;

class ActionLogController extends Controller
{
    /**
     *  App Version List Page.
     */
    public function index(Request $request)
    {
        if ($request->ajax() and $request->isMethod('get')) {
            $data = $request->all();
            $conditions = [];
            $conditions2 = [];
            if (isset($data['search']['value']) and !empty($data['search']['value'])) {
                $conditions = [['details', 'like', "%{$data['search']['value']}%"]];
            }
            // Pagination Parameters
            $datatable = new DataTableHelper();
            $params = $datatable->paginateParams($data);
            $data['data'] = ActionLog::with('user')
                ->where($conditions)
                ->orderBy($params['orderColumn'], $params['orderDirection'])
                ->limit($params['perpage'])
                ->offset($params['offset'])
                ->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = ActionLog::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }
        return view('admin.actionLog.index');
    }
}

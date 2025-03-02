<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ActionLog;

class LanguageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Language List Page.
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
            $data['data'] = Language::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = Language::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        $data['user_id'] = auth()->user()->id;

        return view('language.index', $data);
    }

    /**
     *  Language Approve.
     */
    public function approve(Request $request, $id)
    {
        $language = Language::find($id);
        $language->status = 1;
        $approved = $language->save();

        if ($approved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'language',
                'actionType' => 'approve',
                'value' => '1',
                'details' => 'Language id ' . $id . ' approved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Language approved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }

    /**
     *  Language Unapprove.
     */
    public function unapprove(Request $request, $id)
    {
        $language = Language::find($id);
        $language->status = 0;
        $unapproved = $language->save();

        if ($unapproved) {
            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $id,
                'entityType' => 'language',
                'actionType' => 'unapprove',
                'value' => '0',
                'details' => 'Language id ' . $id . ' unapproved',
            ]);

            return response([
                'status' => true,
                'msg' => 'Language unapproved successfully!',
            ], 200, []);
        }

        return response([
            'status' => false,
            'msg' => '',
        ], 200, []);
    }
}

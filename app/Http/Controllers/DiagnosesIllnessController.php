<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\DiagnosesIllness;
use App\Models\Language;
use App\Models\LanguageText;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ActionLog;

class DiagnosesIllnessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     *  Diagnoses Illness List Page.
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
            $data['data'] = DiagnosesIllness::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
            $data['recordsFiltered'] = $data['recordsTotal'] = DiagnosesIllness::where($conditions)->count();
            $data['offset'] = $params['offset'];

            return response($data, 200, []);
        }

        $data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
        $data['languageEN'] = Language::where('short_name', 'EN')->first();

        return view('diagnosesIllness.index', $data);
    }

    /**
     *  Diagnoses Illness Store.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make(
                $data,
                [
                    'type' => 'required',
                    'status' => 'required',
                    'icdCode' => 'required',
                    'icd10Code' => 'required',
                ],
                [
                    'languageEN.*' => 'required'
                ],
                [
                    'languageEN.*.required' => 'The Text (English) field is required'
                ]
            );

            $engName = $request->languageEN[1];

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $diagnosesIllnessExists = DiagnosesIllness::where([['name', $engName]])->count();

            if ($diagnosesIllnessExists > 0) {
                return response()->json(['error' => $engName . ' diagnoses illness already exist!'], 200);
            }

            $illness = DiagnosesIllness::create([
                'name' => $engName,
                'type' => $data['type'],
                'status' => $data['status'],
                'icd_code' => $data['icdCode'],
                'icd_10code' => $data['icd10Code'],
            ]);
            $en = LanguageText::create([
                'language_id' => 1,
                'text' => $engName,
                'type' => 'DiagnosesIllness',
                'model_id' => $illness->id
            ]);

            foreach ($data['language_id'] as $lId => $value) {
                LanguageText::create([
                    'language_id' => $lId,
                    'text' => $value,
                    'type' => 'DiagnosesIllness',
                    'parent_id' => $en->id,
                    'model_id' => $illness->id
                ]);
            }

            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $illness->id,
                'entityType' => 'diagnosesIllness',
                'actionType' => 'add',
                'value' => $engName,
                'details' => 'New diagnoses illness added with id ' . $illness->id,
            ]);

            return redirect("diagnoses-illness/index")->with('message', 'Diagnoses Illness added successfully!');
        }

        $data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
        $data['languageEN'] = Language::where('short_name', 'EN')->first();
        $data['languagesDesc'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
        $data['languageENDesc'] = Language::where('short_name', 'EN')->first();
        return view('diagnosesIllness.add', $data);
    }

    /**
     *  Diagnoses Illness Manage.
     */
    public function manage(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $validator = Validator::make($data, [
                'type' => 'required',
                'status' => 'required',
                'icdCode' => 'required',
                'icd10Code' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 200);
            }
            $diagnosesIllness = DiagnosesIllness::find($id);
            $diagnosesIllness->type = $data['type'];
            $diagnosesIllness->status = $data['status'];
            $diagnosesIllness->icd_code = $data['icdCode'];
            $diagnosesIllness->icd10_code = $data['icd10Code'];
            $update = $diagnosesIllness->save();

            if ($update) {
                ActionLog::create([
                    'user_id' => auth()->user()->id,
                    'item_id' => $id,
                    'entityType' => 'diagnosesIllness',
                    'actionType' => 'update',
                    'value' => '-',
                    'details' => 'Diagnoses Illness id ' . $id . ' updated',
                ]);

                $diagnosesIllness = DiagnosesIllness::where('id', $diagnosesIllness->id)->first();
                return response()->json(['msg' => 'Diagnoses Illness updated successfully!', 'data' => $diagnosesIllness], 200);
            }
        }

        $diagnosesIllnessData = DiagnosesIllness::find($id);
        $data['diagnosesIllness'] = $diagnosesIllnessData;

        $data['data_text'] = LanguageText::where([['type', 'DiagnosesIllness'], ['model_id', $id]])->pluck('text', 'language_id');
        $data['data_id'] = LanguageText::where([['type', 'DiagnosesIllness'], ['model_id', $id]])->pluck('id', 'language_id');
        $data['data_en'] = LanguageText::where([['type', 'DiagnosesIllness'], ['model_id', $diagnosesIllnessData->id]])->where('parent_id', 0)->first();

        $data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
        $data['languageEN'] = Language::where('short_name', 'EN')->first();

        $data['logs'] = ActionLog::with('user')->where('entityType', 'diagnosesIllness')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

        return view('diagnosesIllness.manage', $data);
    }

    /**
     *  Diagnoses Illness Update Page.
     */
    public function update(Request $request, $id)
    {
        $record = LanguageText::where('id', $id)->with('language')->first();

        if ($request->isMethod('post')) {
            $input = $request->all();
            $checkIsDiagnosesIllness = LanguageText::where('id', $id)->where('parent_id', 0)->first();
            $diagnosesIllnessId = $record->model_id;

            if ($checkIsDiagnosesIllness) {
                $illness = DiagnosesIllness::find($checkIsDiagnosesIllness->model_id);
                $illness->name = $input['text'];
                $illness->save();
            }

            ActionLog::create([
                'user_id' => auth()->user()->id,
                'item_id' => $illness->id,
                'entityType' => 'diagnosesIllness',
                'actionType' => 'update',
                'value' => '-',
                'details' => 'Diagnoses Illness id ' . $illness->id . ' updated',
            ]);

            $record->text = $input['text'];
            $record->save();

            return redirect("diagnoses-illness/manage/{$diagnosesIllnessId}")->with('message', 'Diagnoses illness updated sucessfully!');
        }

        $data['data'] = $record;

        return view('diagnosesIllness.update', $data);
    }
}

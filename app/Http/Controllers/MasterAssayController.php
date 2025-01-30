<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use App\Models\LanguageText;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\MasterAssay;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Models\ActionLog;

class MasterAssayController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  LanguageText List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['name', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = MasterAssay::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = MasterAssay::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		return view('masterAssay.index');
	}
	/**
	 *  MasterAssay add page.
	 */
	public function store(Request $request) {
		if ($request->isMethod('post')) {
			$input = $request->all();
			$validator = Validator::make(
				$input,
				[
					'languageEN.*' => 'required'
				],
				[
					'languageEN.*.required' => 'The Text (English) field is required'
				]
			);
			if (!$validator->fails()) {
				foreach ($input['languageEN'] as $lId => $value) {
					$master = MasterAssay::create([
						'name' => $value,
						'description' => 'Description for ' . $value,
					]);
					$en = LanguageText::create([
						'language_id' => $lId,
						'text' => $value,
						'type' => 'MasterAssay',
						'model_id' => $master->id
					]);
					$enDescription = LanguageText::create([
						'language_id' => $lId,
						'text' => 'Description for ' . $value,
						'type' => 'MasterAssayDescription',
						'model_id' => $master->id
					]);

					break;
				}
				foreach ($input['language_id'] as $lId => $value) {
					LanguageText::create([
						'language_id' => $lId,
						'text' => $value,
						'type' => 'MasterAssay',
						'parent_id' => $en->id,
						'model_id' => $master->id
					]);

					LanguageText::create([
						'language_id' => $lId,
						'text' => 'Description for ' . $value,
						'type' => 'MasterAssayDescription',
						'parent_id' => $en->id,
						'model_id' => $master->id
					]);
				}

				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $master->id,
					'entityType' => 'masterAssay',
					'actionType' => 'add',
					'value' => $master->name,
					'details' => 'New master assay added with id ' . $master->id,
				]);

				return redirect("master-assay/list")->with('message', 'Master Assay added successfully!');
			}

			$data['error'] = $validator->errors()->first();
			$data['input'] = $input;
		}

		$data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
		$data['languageEN'] = Language::where('short_name', 'EN')->first();
		return view('masterAssay.add', $data);
	}

	/**
	 *  MasterAssay Manage.
	 */
	public function manage($id) {
		$master = MasterAssay::find($id);
		$data['master'] = $master;
		$data['data_text'] = LanguageText::where([['type', 'MasterAssay'], ['model_id', $id]])->pluck('text', 'language_id');
		$data['data_id'] = LanguageText::where([['type', 'MasterAssay'], ['model_id', $id]])->pluck('id', 'language_id');
		$data['data_en'] = LanguageText::where([['type', 'MasterAssay'], ['model_id', $master->id]])->where('parent_id', 0)->first();

		$data['data_text_description'] = LanguageText::where([['type', 'MasterAssayDescription'], ['model_id', $id]])->pluck('text', 'language_id');
		$data['data_id_description'] = LanguageText::where([['type', 'MasterAssayDescription'], ['model_id', $id]])->pluck('id', 'language_id');
		$data['data_en_description'] = LanguageText::where([['type', 'MasterAssayDescription'], ['model_id', $master->id]])->where('parent_id', 0)->first();

		$data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
		$data['languageEN'] = Language::where('short_name', 'EN')->first();
		
		$data['logs'] = ActionLog::with('user')->where('entityType', 'masterAssay')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

		return view('masterAssay.manage', $data);
	}

	/**
	 *  MasterAssay Update Page.
	 */
	public function update(Request $request, $id) {
		$record = LanguageText::where('id', $id)->with('language')->first();
		$record_description = LanguageText::where([['type', 'MasterAssayDescription'], ['model_id', $record->model_id], ['language_id', $record->language_id]])->with('language')->first();

		if ($request->isMethod('post')) {
			$input = $request->all();
			$checkIsMaster = LanguageText::where('id', $id)->where('parent_id', 0)->first();
			$masterId = $record->model_id;

			if ($checkIsMaster) {
				$master = MasterAssay::find($checkIsMaster->model_id);
				$master->name = $input['text'];
				$master->description = $input['description'];
				$master->save();
			}

			$parentId = $id;
			if ($record->parent_id) {
				$parentId = $record->parent_id;
			}

			$record->text = $input['text'];
			$record_description->text = $input['description'];

			$record->save();
			$record_description->save();

			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $parentId,
				'entityType' => 'masterAssay',
				'actionType' => 'update',
				'value' => '-',
				'details' => 'Master assay id ' . $parentId . ' updated',
			]);

			return redirect("master-assay/manage/{$masterId}")->with('message', 'Result description updated sucessfully!');
		}

		$data['data'] = $record;
		$data['data_description'] = $record_description;

		return view('masterAssay.update', $data);
	}

	public function approve(Request $request, $id) {
		$masterAssay = MasterAssay::find($id);
		$masterAssay->approved_by = Auth::user()->id;
		$masterAssay->approval_status = 1;
		$approved = $masterAssay->save();

		if ($approved) {
			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $id,
				'entityType' => 'masterAssay',
				'actionType' => 'approve',
				'value' => '1',
				'details' => 'Master assay id ' . $id . ' approved',
			]);

			return response([
				'status' => true,
				'msg' => 'Master Assay approved successfully!',
			], 200, []);
		}

		return response([
			'status' => false,
			'msg' => '',
		], 200, []);
	}

	public function unapprove(Request $request, $id) {
		$masterAssay = MasterAssay::find($id);
		$masterAssay->approved_by = 0;
		$masterAssay->approval_status = 0;
		$approved = $masterAssay->save();

		if ($approved) {
			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $id,
				'entityType' => 'masterAssay',
				'actionType' => 'unapprove',
				'value' => '0',
				'details' => 'Master assay id ' . $id . ' unapproved',
			]);

			return response([
				'status' => true,
				'msg' => 'Master Assay unapproved successfully!',
			], 200, []);
		}

		return response([
			'status' => false,
			'msg' => '',
		], 200, []);
	}
}

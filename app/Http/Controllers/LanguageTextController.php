<?php

namespace App\Http\Controllers;

use Auth;
use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\LanguageText;
use App\Models\Language;
use App\Models\AssayItemTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ActionLog;

class LanguageTextController extends Controller {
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
				$conditions = [['text', 'like', "%{$data['search']['value']}%"]];
			}
			$conditions[] = array(
				'parent_id', '=', 0
			);

			$conditions[] = array(
				'type', '=', 'AssayItemTemplate'
			);

			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = LanguageText::where($conditions)->with('language')->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = LanguageText::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		$data['user_id'] = auth()->user()->id;

		return view('languageText.index', $data);
	}

	/**
	 *  LanguageText Approve.
	 */
	public function approve($id) {
		$languageText = LanguageText::find($id);
		$validate = LanguageText::where('parent_id', $id)->where('text', null)->count();
		
		if ($validate == 0) {
			$languageText->approved_by = Auth::user()->id;
			$languageText->approval_status = 1;
			$approved = $languageText->save();

			if ($approved) {
				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $id,
					'entityType' => 'languageText',
					'actionType' => 'approve',
					'value' => '1',
					'details' => 'Language text id ' . $id . ' approved',
				]);

				return response([
					'status' => true,
					'msg' => 'Result description approved successfully!',
				], 200, []);
			}
		}

		return response([
			'status' => false,
			'msg' => 'Please fill all the translations.',
		], 200, []);
	}

	/**
	 *  LanguageText Unapprove.
	 */
	public function unapprove($id) {
		$languageText = LanguageText::find($id);
		$validate = LanguageText::where('parent_id', $id)->where('text', null)->count();
		
		if ($validate == 0) {
			$languageText->approved_by = 0;
			$languageText->approval_status = 0;
			$approved = $languageText->save();

			if ($approved) {
				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $id,
					'entityType' => 'languageText',
					'actionType' => 'unapprove',
					'value' => '0',
					'details' => 'Language text id ' . $id . ' unapproved',
				]);

				return response([
					'status' => true,
					'msg' => 'Result description unapproved successfully!',
				], 200, []);
			}
		}
		return response([
			'status' => false,
			'msg' => 'Please fill all the translations.',
		], 200, []);
	}

	/**
	 *  LanguageText Store.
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
					$en = LanguageText::create([
						'language_id' => $lId,
						'text' => $value,
						'type' => 'AssayItemTemplate'
					]);
					break;
				}
				foreach ($input['language_id'] as $lId => $value) {
					LanguageText::create([
						'language_id' => $lId,
						'text' => $value,
						'type' => 'AssayItemTemplate',
						'parent_id' => $en->id
					]);
				}

				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $en->id,
					'entityType' => 'languageText',
					'actionType' => 'add',
					'value' => $en->text,
					'details' => 'New language text added with id ' . $en->id,
				]);

				return redirect("language-text/list")->with('message', 'Result description added successfully!');
			}
			$data['error'] = $validator->errors()->first();
			$data['input'] = $input;
		}
		$data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
		$data['languageEN'] = Language::where('short_name', 'EN')->first();
		return view('languageText.add', $data);
	}

	/**
	 *  LanguageText delete.
	 */
	public function destroy($id) {
		$check = AssayItemTemplate::where('description_id', $id)->count();
		if ($check > 0) {
			return response()->json(['success' => false, 'msg' => 'Unable to delete this description as its being used by product template.'], 200);
		}
		$record = LanguageText::find($id)->delete();
		return response()->json(['success' => true], 200);
	}

	/**
	 *  LanguageText Manage.
	 */
	public function manage(Request $request, $id) {
		$data['data_text'] = LanguageText::where('parent_id', $id)->pluck('text', 'language_id');
		$data['data_id'] = LanguageText::where('parent_id', $id)->pluck('id', 'language_id');
		$data['data_en'] = LanguageText::find($id);
		$data['languages'] = Language::where('short_name', '!=', 'EN')->pluck('name', 'id');
		$data['languageEN'] = Language::where('short_name', 'EN')->first();
		$data['logs'] = ActionLog::with('user')->where('entityType', 'languageText')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

		return view('languageText.manage', $data);
	}

	/**
	 *  LanguageText Update Page.
	 */
	public function update(Request $request, $id) {
		$record = LanguageText::where('id', $id)->with('language')->first();

		if ($request->isMethod('post')) {
			$input = $request->all();
			$parentId = $id;

			if ($record->parent_id) {
				$parentId = $record->parent_id;
			}

			$record->text = $input['text'];
			$record->save();

			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $parentId,
				'entityType' => 'languageText',
				'actionType' => 'update',
				'value' => '-',
				'details' => 'Language text id ' . $parentId . ' updated',
			]);

			return redirect("language-text/manage/{$parentId}")->with('message', 'Result description updated sucessfully!');
		}

		$data['data'] = $record;

		return view('languageText.update', $data);
	}
}

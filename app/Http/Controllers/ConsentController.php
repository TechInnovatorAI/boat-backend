<?php

namespace App\Http\Controllers;

use App\Helpers\DataTableHelper;
use Illuminate\Routing\Controller;
use App\Models\ConsentText;
use App\Models\Language;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ConsentHelper;
use App\Models\ActionLog;

class ConsentController extends Controller {
	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  Consent List Page.
	 */
	public function getConsentList(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['text', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = ConsentText::leftJoin('languages', 'consent_text.language_id', '=', 'languages.id')
				->leftJoin('admins', 'consent_text.approved_by', '=', 'admins.id')
				->where($conditions)
				->orderBy($params['orderColumn'], $params['orderDirection'])
				->limit($params['perpage'])->offset($params['offset'])
				->select('consent_text.*', 'languages.name', 'admins.first_name', 'admins.last_name')
				->get();

			$data['recordsFiltered'] = $data['recordsTotal'] = ConsentText::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		return view('consent.consent-list');
	}

	/**
	 *  Update Consent Page.
	 */
	public function updateConsent(Request $request, $id) {
		if ($request->isMethod('post')) {
			$data = $request->all();
			$validator = Validator::make($data, [
				'type' => 'required',
				'text' => 'required',
				'version' => 'required',
				'language' => 'required',
			]);

			if ($validator->fails()) {
				return response()->json(['error' => $validator->errors()->first()], 200);
			}

			$consentExists = ConsentText::where([['type', $request->type], ['id', '!=', $id], ['version', $request->version], ['language_id', $request->language]])->count();

			if ($consentExists > 0) {
				$currentLanguage = Language::find($request->language);

				return response()->json(['error' => 'Consent version <b>' . $request->version . '</b> and <b>' . $currentLanguage->name  . '</b> language already exist!'], 200);
			}

			$consent = ConsentText::find($id);
			$consent->text = $data['text'];
			$consent->type = $data['type'];
			$consent->version = $data['version'];
			$consent->language_id = $data['language'];
			$consent->approval_status = 0;
			$consent->approved_by = 0;
			$update = $consent->save();

			if ($update) {
				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $id,
					'entityType' => 'consent',
					'actionType' => 'update',
					'value' => '-',
					'details' => 'Consent id ' . $id . ' updated',
				]);

				$pc = ConsentText::where('id', $consent->id)->first();

				return response()->json(['msg' => 'Consent updated successfully!', 'data' => $pc], 200);
			}
		}

		$currentConsent = ConsentText::find($id);
		$data['consent'] = $currentConsent;
		$currentLanguage = Language::where('id', $currentConsent->language_id)->select()->get()->first();
		$data['language'] = $currentLanguage->id;
		$currentApprovedBy = Admin::where('id', $currentConsent->approved_by)->select('first_name', 'last_name')->get()->first();
		
		if ($currentApprovedBy) {
			$data['approved_by'] = $currentApprovedBy->first_name . ' ' . $currentApprovedBy->last_name;
		}

		$data['languages'] = Language::get();

		return view('consent.consent-update', $data);
	}

	/**
	 *  View Consent Page.
	 */
	public function viewConsent(Request $request, $id) {
		$currentConsent = ConsentText::find($id);
		$data['consent'] = $currentConsent;
		$currentLanguage = Language::where('id', $currentConsent->language_id)->select()->get()->first();
		$data['language'] = $currentLanguage->id;
		$currentApprovedBy = Admin::where('id', $currentConsent->approved_by)->select('first_name', 'last_name')->get()->first();
		
		if ($currentApprovedBy) {
			$data['approved_by'] = $currentApprovedBy->first_name . ' ' . $currentApprovedBy->last_name;
		}

		$data['languages'] = Language::get();
		$data['consentId'] = $id;
		$data['consentReleased'] = $currentConsent->is_released;
		$data['logs'] = ActionLog::with('user')->where('entityType', 'consent')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

		return view('consent.consent-view', $data);
	}

	/**
	 *  Store Consent Page.
	 */
	public function storeConsent(Request $request) {
		if ($request->isMethod('post')) {
			$data = $request->all();
			$validator = Validator::make($data, [
				'type' => 'required',
				'text' => 'required',
				'version' => 'required',
				'language' => 'required',
			]);
			if ($validator->fails()) {
				return response()->json(['error' => $validator->errors()->first()], 200);
			}

			$consentExists = ConsentText::where([['type', $request->type], ['version', $request->version], ['language_id', $request->language]])->count();

			if ($consentExists > 0) {
				$currentLanguage = Language::find($request->language);

				return response()->json(['error' => 'Consent version <b>' . $request->version . '</b> and <b>' . $currentLanguage->name  . '</b> language already exist!'], 200);
			}

			$consent = new ConsentText();
			$consent->text = $data['text'];
			$consent->type = $data['type'];
			$consent->version = $data['version'];
			$consent->language_id = $data['language'];
			$consent->approval_status = 0;
			$consent->approved_by = 0;

			if ($consent->save()) {
				ActionLog::create([
					'user_id' => auth()->user()->id,
					'item_id' => $consent->id,
					'entityType' => 'consent',
					'actionType' => 'add',
					'value' => substr(strip_tags($data['text']), 0, 20),
					'details' => 'New consent added with id ' . $consent->id,
				]);

				return response()->json(['msg' => 'Consent added successfully!'], 200);
			}
		}

		$data['languages'] = Language::get();

		return view('consent.consent-add', $data);
	}

	public function approveConsent($id) {
		$consentExists = ConsentText::where('id', $id)->count();

		if ($consentExists <= 0) {
			return response()->json(['error' => 'Consent does not exist'], 200);
		}

		$consent = ConsentText::find($id);
		$consent->approval_status = 1;
		$consent->approved_by = auth()->user()->id;
		$update = $consent->save();

		if ($update) {
			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $id,
				'entityType' => 'consent',
				'actionType' => 'approve',
				'value' => '0',
				'details' => 'Consent id ' . $id . ' approved',
			]);

			$pc = ConsentText::where('id', $consent->id)->first();

			return redirect('/consent/list');
		}
	}

	public function releaseConsent($id) {
		$consentExists = ConsentText::where('id', $id);

		if ($consentExists->count() <= 0) {
			return response()->json(['error' => 'Consent does not exist'], 200);
		}

		$currentConsent = $consentExists->first();

		ConsentText::where('id', $id)
			->where('language_id', $currentConsent['language_id'])
			->where('is_released', 1)
			->update(['is_released' => 0]);

		$consent = ConsentText::find($id);
		$consent->is_released = 1;
		$update = $consent->save();

		if ($update) {
			ActionLog::create([
				'user_id' => auth()->user()->id,
				'item_id' => $id,
				'entityType' => 'consent',
				'actionType' => 'release',
				'value' => '1',
				'details' => 'Consent id ' . $id . ' released',
			]);

			return redirect('/consent/list');
		}
	}
}

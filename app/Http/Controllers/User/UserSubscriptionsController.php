<?php

namespace App\Http\Controllers\User;

use App\Helpers\DataTableHelper;
use App\Models\SubscriptionsHistory;
use App\Models\UserSubscriptions;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserSubscriptionsController extends Controller {

	public function __construct() {
		$this->middleware('auth');
	}

	/**
	 *  User Subscriptions List Page.
	 */
	public function index(Request $request) {
		if ($request->ajax() and $request->isMethod('get')) {
			$data = $request->all();
			$conditions = [];
			if (isset($data['search']['value']) and !empty($data['search']['value'])) {
				$conditions = [['subscription_id', 'like', "%{$data['search']['value']}%"]];
			}
			// Pagination Parameters
			$datatable = new DataTableHelper();
			$params = $datatable->paginateParams($data);
			$data['data'] = UserSubscriptions::where($conditions)->orderBy($params['orderColumn'], $params['orderDirection'])->limit($params['perpage'])->offset($params['offset'])->get();
			$data['recordsFiltered'] = $data['recordsTotal'] = UserSubscriptions::where($conditions)->count();
			$data['offset'] = $params['offset'];

			return response($data, 200, []);
		}

		return view('userSubscriptions.index');
	}

	
	public function subType($type) {
		switch ($type) {
			case 1:
				return 'GooglePlay RECOVERED';
			case 2:
				return 'GooglePlay RENEWED';
			case 3:
				return 'GooglePlay CANCELED';
			case 4:
				return 'GooglePlay PURCHASED';
			case 5:
				return 'GooglePlay ON_HOLD';
			case 6:
				return 'GooglePlay IN_GRACE_PERIOD';
			case 7:
				return 'GooglePlay RESTARTED';
			case 8:
				return 'GooglePlay PRICE_CHANGE_CONFIRMED';
			case 9:
				return 'GooglePlay DEFERRED';
			case 10:
				return 'GooglePlay PAUSED';
			case 11:
				return 'GooglePlay PAUSE_SCHEDULE_CHANGED';
			case 12:
				return 'GooglePlay REVOKED';
			case 13:
				return 'GooglePlay EXPIRED';
			case 14:
				return 'AppStore SUBSCRIBED';
			case 15:
				return 'AppStore DID_RENEW';
			case 16:
				return 'AppStore INTERACTIVE_RENEWAL';
			case 17:
				return 'AppStore DID_CHANGE_RENEWAL_STATUS';
			case 18:
				return 'AppStore DID_CHANGE_RENEWAL_PREF';
			case 19:
				return 'AppStore CANCEL';
			case 20:
				return 'AppStore EXPIRED';
			case 21:
				return 'Stripe payment_intent';
			case 22:
				return 'Stripe payment_cancel';
			default:
				return '-';
		}
	}

	public function manage(Request $request, $id) {
		$data['userSubscription'] = UserSubscriptions::with('user')->find($id);
		$subHistory = SubscriptionsHistory::where('user_subscription_id', $id)->orderBy('created_at', 'desc')->get();
		// $data['logs'] = ActionLog::with('user')->where('entityType', 'company')->where('item_id', $id)->orderBy('created_at', 'DESC')->get();

		foreach($subHistory as $subHistoryItem) {
			$subHistoryItem->type = $this->subType($subHistoryItem->type);
		}

		$data['subscriptionsHistory'] = $subHistory;

		return view('userSubscriptions.manage', $data);
	}
}

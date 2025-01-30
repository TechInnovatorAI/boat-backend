<?php

namespace App\Http\Controllers\API;

use App\Models\UserSubscriptions;
use App\Models\SubscriptionsHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Routing\Controller;

class StripeController extends Controller {
	public function api_response($data, $success = true, $message = null, $status = 200, $type = null) {
    if (is_object($data)) {
      $data = $data->toArray();
    } else if (empty($data)) {
      $data = (object)$data;
    }

    $payload = [
      'status' => $success,
      'message' => $message,
      'data' => $data,
      'type' => $type
    ];

    return response()->json($payload, $status);
  }

	/**
	 * @OA\Post(
	 *     path="/api/listen-stripe",
	 *     tags={"Subscription"},
	 *     summary="Listen for Stripe events",
	 *     description="Listen for Stripe events",
	 *     operationId="listen",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Stripe Event data",
	 *     )
	 * )
	 */
	public function listen(Request $request) {
		$data = $request->all();

		$type = 0;

		switch ($data['type']) {
			case 'payment_intent.succeeded':
				$type = 21;
				break;
			case 'payment_intent.failed':
				$type = 22;
				break;
		}

		$dataModel = $data['data'];
		$objectModel = $dataModel['object'];
		
		if (isset($objectModel)) {
			if (isset($objectModel['id']) && isset($objectModel['source']) && isset($objectModel['amount_received'])) {
				$metadata = $objectModel['metadata'];

				if (isset($metadata)) {
					$isAnyActiveSubscription = UserSubscriptions::where('user_id', $metadata['user_id'])->where('status', 1)->get()->first();
	
					if ($isAnyActiveSubscription) {
						$apiMessage = trans('There is another active subscription');
			
						$data = [
							'user_id' => $metadata['user_id'],
							'device_type' => 'web',
							'token' => $request->token,
						];
				
						return $this->api_response($data, true, $apiMessage);
					}
	
					$subscriptionHistory = new SubscriptionsHistory();
					$subscriptionHistory->user_id = $metadata['user_id'];
					$subscriptionHistory->type = $type;
					$subscriptionHistory->user_subscription_id = $objectModel['source'];
					$subscriptionHistory->transaction_id = $objectModel['id'];
					$subscriptionHistory->transaction_status = $objectModel['status'] === 'succeeded';
					$subscriptionHistory->order_id = $metadata['order_id'];
					$subscriptionHistory->price = $objectModel['amount_received'];
					$subscriptionHistory->currency = $objectModel['currency'];
					$subscriptionHistory->transaction_time = $data['created'];
					$subscriptionHistory->transaction_response = json_encode($data);
					$subscriptionHistory->save();
	
					if ($type === 21) {
						$userSubscription = new UserSubscriptions();
						$userSubscription->user_id = $metadata['user_id'];
						$userSubscription->product_id = $metadata['product_name'];
						$userSubscription->subscription_id = $metadata['subscription_id'];
						$userSubscription->original_transaction_id = $metadata['order_id'];
						$userSubscription->device_type = 'Web';
						$userSubscription->auto_renew = $metadata['payment_type']  === 'recurring' ? 1 : 0;
						$userSubscription->ends_at = strtotime($metadata['next_payment_date']) * 1000;
						$userSubscription->status = 1;
						$userSubscription->save();

						$apiMessage = trans('Data added into DB');
			
						$data = [
							'user_id' => $metadata['user_id'],
							'device_type' => 'web',
							'token' => $request->token,
						];
				
						return $this->api_response($data, true, $apiMessage);
					}
				} else {
					$apiMessage = trans('Data object metadata is not set');
			
					$data = [
						'user_id' => '-',
						'device_type' => 'web',
						'token' => $request->token,
					];
			
					return $this->api_response($data, true, $apiMessage);
				}
			} else {
				$apiMessage = trans('Data object keys are not set');
			
				$data = [
					'user_id' => '-',
					'device_type' => 'web',
					'token' => $request->token,
				];
		
				return $this->api_response($data, true, $apiMessage);
			}
		} else {
			$apiMessage = trans('Data object is not set');
			
			$data = [
				'user_id' => '-',
				'device_type' => 'web',
				'token' => $request->token,
			];
	
			return $this->api_response($data, true, $apiMessage);
		}
	}
}

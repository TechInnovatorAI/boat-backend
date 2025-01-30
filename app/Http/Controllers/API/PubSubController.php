<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Google\Cloud\PubSub\PubSubClient;
use App\Models\UserSubscriptions;
use App\Models\SubscriptionsHistory;
use Illuminate\Support\Facades\Log;

class PubSubController extends BaseController {
	public function verifyPurchase(Request $request) {
		// Log::info('verifyPurchase method');
		
		$currentUserId = auth('api')->user()->ID;

		$isAnyActiveSubscription = UserSubscriptions::where('user_id', $currentUserId)->where('status', 1)->get()->first();

		if ($isAnyActiveSubscription) {
			$apiMessage = trans('There is another active subscription');

			$data = [
				'user_id' => $currentUserId,
				'device_type' => 'iOS',
				'token' => $request->token,
			];
	
			return parent::api_response($data, true, $apiMessage);
		}

		// Log::info('<<<<<<');
		// Log::info('VERIFY PURCHASE IS HERE FOR SHILPA');
		// Log::info($request->device_type);
		// Log::info($request->product_id);
		// Log::info('>>>>>>');

		$data = $request->all();
		$validator = Validator::make($data, [
			'device_type' => 'required',
			'token' => 'required',
		]);

		if ($validator->fails()) {
			return response()->json(['error' => $validator->errors()], 422);
		}

		if ($request->device_type === 'iOS') {
			return $this->handleIOS($currentUserId, $request->token, $request->device_type); // base 64 receipt data
		} else if ($request->device_type === 'Android') {
			return $this->handleAndroid($currentUserId, $request->token, $request->device_type, $request->product_id);
		}

		$apiMessage = trans('Something went wrong. Please provide a valid device type.');

		return parent::api_response([], false, $apiMessage);
	}

	// AppStore
	public function handleIOS($userId, $token, $deviceType) {
		// Log::info('verifyPurchase handleIOS method');
		// Log::info('verifyPurchase handleIOS userId');
		// Log::info($userId);

		// "https://buy.itunes.apple.com/verifyReceipt"
		// "https://sandbox.itunes.apple.com/verifyReceipt"

		$password = "7028c7573a964a79b237412c66381f7c";

		$purchaseResponse = Http::withHeaders(['Content-Type' => 'application/json'])
			->post('https://sandbox.itunes.apple.com/verifyReceipt', ['receipt-data' => $token, 'password' => $password, 'exclude-old-transactions' => true])
			->json();

		// purchaseResponse Object
		// https://developer.apple.com/documentation/appstorereceipts/responsebody
		if (isset($purchaseResponse) && isset($purchaseResponse['status']) && $purchaseResponse['status'] === 0) {
			$renewData = $purchaseResponse['pending_renewal_info'];
			$elementRenewData = reset($renewData);

			$latestsReceiptInfo = $purchaseResponse['latest_receipt_info'];
			$firstLatestReceiptInfo = reset($latestsReceiptInfo);

			// Log::info('verifyPurchase AppStore $renewData');
			// Log::info($renewData);

			// Log::info('verifyPurchase AppStore $latestsReceiptInfo');
			// Log::info($latestsReceiptInfo);

			// Log::alert($firstLatestReceiptInfo['expires_date_ms']);

			$original_transaction_id = $firstLatestReceiptInfo['original_transaction_id'];

			$subscriptionUserDetails = UserSubscriptions::where('original_transaction_id', $original_transaction_id)->latest()->first();

			if ($subscriptionUserDetails && $userId === $subscriptionUserDetails->user_id) {
				$subscriptionUserDetails->status = 1;
				$subscriptionUserDetails->ends_at = $firstLatestReceiptInfo['expires_date_ms'];
				$subscriptionUserDetails->save();

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $userId;
				$subscriptionHistory->type = 14;
				$subscriptionHistory->user_subscription_id = $subscriptionUserDetails->id;
				$subscriptionHistory->transaction_id = $firstLatestReceiptInfo['product_id'];
				$subscriptionHistory->original_transaction_id = $original_transaction_id;
				$subscriptionHistory->transaction_status = $purchaseResponse['status'] === 0;
				$subscriptionHistory->order_id = $original_transaction_id;
				$subscriptionHistory->price = 0;
				$subscriptionHistory->currency = '';
				$subscriptionHistory->transaction_time = $firstLatestReceiptInfo['original_purchase_date_ms'];
				$subscriptionHistory->transaction_response = json_encode($purchaseResponse);
				$subscriptionHistory->save();
			} else {
				$userSubscription = new UserSubscriptions();
				$userSubscription->user_id = $userId;
				$userSubscription->product_id = $firstLatestReceiptInfo['product_id'];
				$userSubscription->subscription_id = $token;
				$userSubscription->original_transaction_id = $original_transaction_id;
				$userSubscription->device_type = $deviceType;
				$userSubscription->auto_renew = $elementRenewData['auto_renew_status'];
				$userSubscription->ends_at = $firstLatestReceiptInfo['expires_date_ms'];
				$userSubscription->status = 1;
				$userSubscription->save();

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $userId;
				$subscriptionHistory->type = 14;
				$subscriptionHistory->user_subscription_id = $userSubscription->id;
				$subscriptionHistory->transaction_id = $firstLatestReceiptInfo['product_id'];
				$subscriptionHistory->original_transaction_id = $original_transaction_id;
				$subscriptionHistory->transaction_status = $purchaseResponse['status'] === 0;
				$subscriptionHistory->order_id = $original_transaction_id;
				$subscriptionHistory->price = 0;
				$subscriptionHistory->currency = '';
				$subscriptionHistory->transaction_time = $firstLatestReceiptInfo['original_purchase_date_ms'];
				$subscriptionHistory->transaction_response = json_encode($purchaseResponse);
				$subscriptionHistory->save();
			}

			$apiMessage = trans('Purchase succeeded!');

			$data = [
				'user_id' => $userId,
				'device_type' => 'iOS',
				'token' => $token,
				'product_id' => $firstLatestReceiptInfo['product_id']
			];

			return parent::api_response($data, true, $apiMessage);
		}

		$apiMessage = trans('Fail to purchase');

		$data = [
			'user_id' => $userId,
			'device_type' => 'iOS',
			'token' => $token,
		];

		return parent::api_response($data, true, $apiMessage);
	}

	// Google Play Store
	public function handleAndroid($userId, $token, $deviceType, $productId) {
		// Log::info('GooglePlay handleAndroid method');

		if (!$productId) {
			$apiMessage = trans('Product id field is required for Android purchase verification.');

			return parent::api_response([], false, $apiMessage);
		}

		$client = new \Google\Client();
		$client->useApplicationDefaultCredentials();
		$client->addScope(\Google_Service_AndroidPublisher::ANDROIDPUBLISHER);

		$serviceAndroidPublisher = new \Google_Service_AndroidPublisher($client);
		$servicePurchaseSubscription = $serviceAndroidPublisher->purchases_subscriptions;

		$packageName = "com.puriapp";

		$purchaseResponse = $servicePurchaseSubscription->get(
			$packageName,
			$productId,
			$token
		);

		$apiMessage = trans('Fail to purchase');

		$subscriptionUserDetails = UserSubscriptions::where('original_transaction_id', $token)->latest()->first();
		
		if (isset($purchaseResponse)) {
			// Log::info('GooglePlay handleAndroid purchaseResponse');

			// Log::info('VERIFY PURCHASE');

			// Log::info(print_r($purchaseResponse, true));

			// Log::info(isset($purchaseResponse->expiryTimeMillis) ? $purchaseResponse->expiryTimeMillis : 'No expiration time');
			// Log::info('===');

			if ($subscriptionUserDetails) {
				// Log::info('GooglePlay handleAndroid subscriptionUserDetails');

				$subscriptionUserDetails->status = 1;
				$subscriptionUserDetails->ends_at = $purchaseResponse->expiryTimeMillis;
				$subscriptionUserDetails->save();

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $userId;
				$subscriptionHistory->type = 4;
				$subscriptionHistory->user_subscription_id = $subscriptionUserDetails->id;
				$subscriptionHistory->transaction_id = $productId;
				$subscriptionHistory->original_transaction_id = $token;
				$subscriptionHistory->transaction_status = $purchaseResponse->paymentState === 1;
				$subscriptionHistory->order_id = $purchaseResponse->orderId;
				$subscriptionHistory->price = $purchaseResponse->priceAmountMicros / 1000000;
				$subscriptionHistory->currency = $purchaseResponse->priceCurrencyCode;
				$subscriptionHistory->transaction_time = $purchaseResponse->startTimeMillis;
				$subscriptionHistory->transaction_response = json_encode($purchaseResponse);
				$subscriptionHistory->save();

			} else {
				// Log::info('GooglePlay handleAndroid no subscriptionUserDetails');

				$userSubscription = new UserSubscriptions();
				$userSubscription->user_id = $userId;
				$userSubscription->product_id = $productId;
				$userSubscription->subscription_id = $token;
				$userSubscription->original_transaction_id = $token;
				$userSubscription->device_type = $deviceType;
				$userSubscription->auto_renew = $purchaseResponse->autoRenewing;
				$userSubscription->ends_at = $purchaseResponse->expiryTimeMillis;
				$userSubscription->status = 1;
				$userSubscription->save();
	
				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $userId;
				$subscriptionHistory->type = 4;
				$subscriptionHistory->user_subscription_id = $userSubscription->id;
				$subscriptionHistory->transaction_id = $productId;
				$subscriptionHistory->original_transaction_id = $token;
				$subscriptionHistory->transaction_status = $purchaseResponse->paymentState === 1;
				$subscriptionHistory->order_id = $purchaseResponse->orderId;
				$subscriptionHistory->price = $purchaseResponse->priceAmountMicros / 1000000;
				$subscriptionHistory->currency = $purchaseResponse->priceCurrencyCode;
				$subscriptionHistory->transaction_time = $purchaseResponse->startTimeMillis;
				$subscriptionHistory->transaction_response = json_encode($purchaseResponse);
				$subscriptionHistory->save();
			}


			$apiMessage = trans('Purchase succeeded!');
		} else {
			// Log::info("Subscription not found");
		}

		$data = [
			'user_id' => $userId,
			'device_type' => 'Android',
			'token' => $token,
			'product_id' => $productId,
		];

		return parent::api_response($data, true, $apiMessage);
	}

	/**
	 * @OA\Post(
	 *     path="/cancel-subscription",
	 *     tags={"Subscription"},
	 *     summary="Cancel an active subscription",
	 *     description="Cancel an active subscription",
	 *     operationId="cancelSubscription",
	 * 		 security={{"token": {}}},
   * 	   @OA\RequestBody(
   *       description="Input data format",
   *       @OA\MediaType(
   *         mediaType="application/x-www-form-urlencoded",
   *         @OA\Schema(
   *           type="object",
   *           @OA\Property(
   *             property="device_type",
   *             description="Device type",
   *             type="device_type",
   *           ),
   *           @OA\Property(
   *             property="product_id",
   *             description="Product id",
   *             type="product_id",
   *           ),
	 *           @OA\Property(
   *             property="token",
   *             description="Token",
   *             type="token",
   *           )
   *         )
   *       )
   *     ),
	 *     @OA\Response(
	 *       response=200,
	 *       description="Subscription canceled",
	 *     ),
	 *     @OA\Response(
	 *       response=422,
	 *       description="Fail to cancel subscription",
	 *     )
	 * )
	 */
	public function cancelSubscription(Request $request) {
		$currentUserId = auth('api')->user()->ID;

		$data = $request->all();
		$validator = Validator::make($data, [
			'device_type' => 'required',
			'product_id' => 'required',
			'token' => 'required',
		]);

		if ($validator->fails()) {
			return response()->json(['error' => $validator->errors()], 422);
		}

		// iOS does not support cancel subscription
		if ($request->device_type === 'iOS') {
			return $this->handleCancelIOS($currentUserId, $request->token); // base 64 receipt data
		} else if ($request->device_type === 'Android') {
			return $this->handleCancelAndroid($currentUserId, $request->token, $request->product_id);
		}
	}

	public function handleCancelIOS($userId, $token) {
		// $client = new \Google\Client();
		// $client->useApplicationDefaultCredentials();
		// $client->addScope(\Google_Service_AndroidPublisher::ANDROIDPUBLISHER);

		// $serviceAndroidPublisher = new \Google_Service_AndroidPublisher($client);
		// $servicePurchaseSubscription = $serviceAndroidPublisher->purchases_subscriptions;

		// $packageName = "com.puriapp";

		// $purchaseResponse = $servicePurchaseSubscription->cancel(
		// 	$packageName,
		// 	$productId,
		// 	$token
		// );

		$purchaseResponse = '';

		if ($purchaseResponse) {
			$userSubscription = UserSubscriptions::where('subscription_id', $token)->first();

			$userSubscription->auto_renew = 0;
			$userSubscription->save();

			$apiMessage = "Subscription canceled";

			$data = [
				'user_id' => $userId,
				'device_type' => 'iOS',
				'token' => $token
			];

			return parent::api_response($data, true, $apiMessage);
		}

		$apiMessage = "Fail to cancel subscription";

		$data = [
			'user_id' => $userId,
			'device_type' => 'iOS',
			'token' => $token
		];

		return parent::api_response($data, true, $apiMessage);
	}

	public function handleCancelAndroid($userId, $token, $productId) {
		$client = new \Google\Client();
		$client->useApplicationDefaultCredentials();
		$client->addScope(\Google_Service_AndroidPublisher::ANDROIDPUBLISHER);

		$serviceAndroidPublisher = new \Google_Service_AndroidPublisher($client);
		$servicePurchaseSubscription = $serviceAndroidPublisher->purchases_subscriptions;

		$packageName = "com.puriapp";

		$purchaseResponse = $servicePurchaseSubscription->cancel(
			$packageName,
			$productId,
			$token
		);

		if ($purchaseResponse) {
			$userSubscription = UserSubscriptions::where('subscription_id', $token)->first();

			$userSubscription->auto_renew = 0;
			$userSubscription->save();

			$apiMessage = "Subscription canceled!";

			$data = [
				'user_id' => $userId,
				'device_type' => 'Android',
				'token' => $token,
				'product_id' => $productId,
			];

			return parent::api_response($data, true, $apiMessage);
		}

		$apiMessage = "Fail to cancel subscription!";

		$data = [
			'user_id' => $userId,
			'device_type' => 'Android',
			'token' => $token,
			'product_id' => $productId,
		];

		return parent::api_response($data, true, $apiMessage);
	}

	/**
	 * @OA\Get(
	 *     path="/api/subscriptions",
	 *     tags={"Subscription"},
	 *     summary="Get active subscription for current user",
	 *     description="Get active subscription for current user",
	 *     operationId="getSubscriptions",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Subscriptions data",
	 *     )
	 * )
	 */
	public function getSubscriptions(Request $request) {
		$userId = auth('api')->user()->ID;

		$subscriptions = UserSubscriptions::where('user_id', $userId)->where('status', 1)->get()->toArray();

		$apiMessage = trans('Subscriptions data');

		return parent::api_response($subscriptions, true, $apiMessage);
	}
}

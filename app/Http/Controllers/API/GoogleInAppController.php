<?php

namespace App\Http\Controllers\API;

use App\Models\UserSubscriptions;
use App\Models\SubscriptionsHistory;
// use App\Models\SubscriptionPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Google_Client;
use Google_Service_AndroidPublisher;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Routing\Controller;

class GoogleInAppController extends Controller {
	private $client;

	public function __construct() {
		$this->client = new Google_Client();
		$this->client->useApplicationDefaultCredentials();
		$this->client->addScope('https://www.googleapis.com/auth/firebase.messaging');
		$this->client->addScope(\Google_Service_AndroidPublisher::ANDROIDPUBLISHER);
	}

	// public function test(Request $request) {
	// 	$client = new Google_Client();
	// 	$client->useApplicationDefaultCredentials();
	// 	$client->addScope('https://www.googleapis.com/auth/firebase.messaging');

	// 	$userDeviceToken = User::find($request->userId);
	// 	$firebaseToken = $userDeviceToken->device_token;
	// 	$project = "purihealthapp";
	// 	// $httpClient = $client->authorize();

	// 	$message = [
	// 		"message" => [
	// 			"token" => $firebaseToken,
	// 			"notification" => [
	// 				"body" => "bodyTest",
	// 				"title" => "titleTest",
	// 			],
	// 			"data" => [
	// 				"type" => $request->type
	// 			]
	// 		]
	// 	];

	// 	$response = $client->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

	// 	$json_response = json_decode($response->getBody());

	// 	Log::info(isset($json_response) ? dd($response) : 'No response');
	// }

	public function sendNotification($userId, $type) {
		$userDeviceToken = User::find($userId);
		// Log::info(isset($userDeviceToken) ? dd($userDeviceToken) : 'No response');

		$firebaseToken = $userDeviceToken->device_token;
		$project = "purihealthapp";
		// Log::info(isset($project) ? dd($project) : 'No response');

		$httpClient = $this->client->authorize();

		$message = [
			"message" => [
				"token" => $firebaseToken,
				"notification" => [
					"body" => "bodyTest",
					"title" => "titleTest",
				],
				"data" => [
					"type" => $type
				]
			]
		];

		$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

		$json_response = json_decode($response->getBody());

		// Log::info(isset($response) ? dd($response) : 'No response');
	}

	/**
	 * @OA\Post(
	 *     path="/api/pubsub",
	 *     tags={"Subscription"},
	 *     summary="Listen for Android events",
	 *     description="Listen for Android events",
	 *     operationId="listenAndroid",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Android Event data",
	 *     )
	 * )
	 */
	public function listenAndroid(Request $request) {
		// Log::info('GooglePlay listenAndroid method');

		$dataRequest = $request->all();
		// Log::info("==================================SERVER DATE===================================");
		// Log::info(date("l jS \of F Y h:i:s A"));
		// Log::info("===========================Request all response==========================");
		// Log::info($data);
		// Log::info("===========================Request Message Data==========================");
		$dataMessageData = $request['message']['data'];
		// Log::info($dataMessageData);
		// Log::info("===========================Request Message Data==========================");
		$dataBase64 = base64_decode($dataMessageData);
		// Log::info($dataBase64);
		$data = json_decode($dataBase64);
		// Log::info("=========================================================================");

		if (!isset($data->subscriptionNotification)) {
			return;
		}

		// Log::info('GooglePlay listenAndroid jsonData');
		// $jsonData = json_decode(json_encode($data), true);
		// Log::info($jsonData);

		$subNot = $data->subscriptionNotification;

		if (count(get_object_vars($subNot)) === 0) {
			return;
		}

		$purchaseToken = $subNot->purchaseToken;
		$subscriptionId = $subNot->subscriptionId;
		$type = $subNot->notificationType;

		// Log::info(isset($type) ? '$type -> ' . $type : 'No $type');

		// Log::info(isset($purchaseToken) ? '$purhcaseToken -> ' . $purchaseToken : 'No $purchaseToken');
		// Log::info(isset($subscriptionId) ? '$subscriptionId -> ' . $subscriptionId : 'No $subscriptionId');
		// Log::info(isset($type) ? '$type -> ' . $type : 'No $type');
		// $expiry_date = $data['eventTimeMillis'];

		// (1) SUBSCRIPTION_RECOVERED - A subscription was recovered from account hold.
		// (2) SUBSCRIPTION_RENEWED - An active subscription was renewed.
		// (3) SUBSCRIPTION_CANCELED - A subscription was either voluntarily or involuntarily cancelled. For voluntary cancellation, sent when the user cancels.
		// (4) SUBSCRIPTION_PURCHASED - A new subscription was purchased.
		// (5) SUBSCRIPTION_ON_HOLD - A subscription has entered account hold (if enabled).
		// (6) SUBSCRIPTION_IN_GRACE_PERIOD - A subscription has entered grace period (if enabled).
		// (7) SUBSCRIPTION_RESTARTED - User has reactivated their subscription from Play > Account > Subscriptions (requires opt-in for subscription restoration).
		// (8) SUBSCRIPTION_PRICE_CHANGE_CONFIRMED - A subscription price change has successfully been confirmed by the user.
		// (9) SUBSCRIPTION_DEFERRED - A subscription's recurrence time has been extended.
		// (10) SUBSCRIPTION_PAUSED - A subscription has been paused.
		// (11) SUBSCRIPTION_PAUSE_SCHEDULE_CHANGED - A subscription pause schedule has been changed.
		// (12) SUBSCRIPTION_REVOKED - A subscription has been revoked from the user before the expiration time.
		// (13) SUBSCRIPTION_EXPIRED - A subscription has expired.

		// $subscriptionDetails = Subscription::where('subscription_id', $purchaseToken)->first();
		// if (!empty($subscriptionDetails)) {
		// putenv('GOOGLE_APPLICATION_CREDENTIALS=' . storage_path('service.json'));

		// $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

		// $client = new Google_Client();
		// $client->setAuthConfig(storage_path('service.json'));
		// $client->addScope('https://www.googleapis.com/auth/androidpublisher');
		$androidService = new \Google_Service_AndroidPublisher($this->client);

		$packageName = "com.puriapp"; // "com.android.puriapp";
		$subscriptionDetail = $androidService->purchases_subscriptions->get($packageName, $subscriptionId, $purchaseToken);

		if (isset($subscriptionDetail)) {
			// $subscriptionDetailData = json_decode(json_encode($subscriptionDetail), true);
			// Log::info('GooglePlay listenAndroid $subscriptionDetailData');
			// Log::info($subscriptionDetailData);

			// Log::info('===START===');
			// Log::info($type);
			// Log::info($purchaseToken);
			// Log::info('GOOGLE IN');
			// Log::info(isset($subscriptionDetail->expiryTimeMillis) ? $subscriptionDetail->expiryTimeMillis : 'No expiration time');

			// $milliseconds = floor(microtime(true) * 1000);

			// Log::info($milliseconds);

			// Log::info($subscriptionDetail->orderId);
			// Log::info($subscriptionDetail->paymentState);

			// Log::info('GooglePlay listenAndroid event type');
			// Log::info($type);

			$subscriptionUserDetails = UserSubscriptions::where('original_transaction_id', $purchaseToken)->latest()->first();
			// Log::info($subscriptionUserDetails);

			// ->where('type', '!=', $type)

			// if ($subscriptionUserDetails) {
			// 	$subscriptionHistoryDetails = SubscriptionsHistory::where('user_subscription_id', $subscriptionUserDetails->id)->where('type', $type)->first();
			// }

			if ($subscriptionUserDetails) {
				// Log::info('GooglePlay listenAndroid subscriptionUserDetails');

				// Log::info(isset($subscriptionUserDetails) ? '$subscriptionUserDetails -> ID -> ' . $subscriptionUserDetails->id : 'No $subscriptionUserDetails ID');

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $subscriptionUserDetails->user_id;
				$subscriptionHistory->type = $type;
				$subscriptionHistory->user_subscription_id = $subscriptionUserDetails->id;
				$subscriptionHistory->transaction_id = $subscriptionId;
				$subscriptionHistory->original_transaction_id = $purchaseToken;
				$subscriptionHistory->transaction_status = $subscriptionDetail->paymentState === 1;
				$subscriptionHistory->order_id = $subscriptionDetail->orderId;
				$subscriptionHistory->price = $subscriptionDetail->priceAmountMicros / 1000000;
				$subscriptionHistory->currency = $subscriptionDetail->priceCurrencyCode;
				$subscriptionHistory->transaction_time = $subscriptionDetail->purchaseTime || 0;
				$subscriptionHistory->transaction_response = json_encode($subscriptionDetail);
				$subscriptionHistory->save();

				// $userDeviceToken = User::find($subscriptionUserDetails->user_id);
				// $firebaseToken = $userDeviceToken->device_token;
				// $project = "purihealthapp";
				// $httpClient = $client->authorize();

				if ($type === 2) { // RENEW
					$subscriptionUserDetails->ends_at = $subscriptionDetail->expiryTimeMillis;
					$subscriptionUserDetails->save();

					// Log::info('RENEW');

					// $message = [
					// 	"message" => [
					// 		"token" => $firebaseToken,
					// 		"notification" => [
					// 			"body" => "bodyTest",
					// 			"title" => "titleTest",
					// 		],
					// 		"data" => [
					// 			"type" => 'renew'
					// 		]
					// 	]
					// ];

					// $response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

					// $json_response = json_decode($response->getBody());

					// Log::info(isset($json_response) ? dd($response) : 'No response');

					// $this->sendNotification($subscriptionUserDetails->user_id, 'renew');
				}

				if ($type === 3) { // CANCEL
					$subscriptionUserDetails->auto_renew = 0;
					$subscriptionUserDetails->save();

					// Log::info('CANCEL');

					// Log::info($subscriptionUserDetails->user_id);
					$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					$firebaseToken = $userDeviceToken->device_token;
					// Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
					$project = "purihealthapp";

					$httpClient = $this->client->authorize();

					// "notification" => [
					// 	"body" => "CANCELBODYTEST",
					// 	"title" => "CANCELTITLETEST",
					// ],

					$message = [
						"message" => [
							"token" => $firebaseToken,
							"data" => [
								"type" => "canceled"
							]
						]
					];

					$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

					$json_response = json_decode($response->getBody());

					// Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
				}

				if ($type === 4) { // PURCHASED
					// Log::info('GooglePlay listenAndroid PURCHASED event');

					// 	Log::info($subscriptionUserDetails->user_id);
					// 	Log::info($subscriptionUserDetails->user_id);
					// 	$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					// 	$firebaseToken = $userDeviceToken->device_token;
					// 	Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
					// 	$project = "purihealthapp";

					// 	$httpClient = $this->client->authorize();

					// 	$message = [
					// 		"message" => [
					// 			"token" => $firebaseToken,
					// 			"notification" => [
					// 				"body" => "PURCHASEDBODYTEST",
					// 				"title" => "PURCHASEDTITLETEST",
					// 			],
					// 		]
					// 	];

					// 	$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

					// 	$json_response = json_decode($response->getBody());

					// 	Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
				}

				if ($type === 7) { // RESTARTED
					$subscriptionUserDetails->auto_renew = 1;
					$subscriptionUserDetails->save();
				}

				if ($type === 13) { // EXPIRED
					$subscriptionUserDetails->status = 0;
					$subscriptionUserDetails->save();

					// Log::info('EXPIRED');

					// $message = [
					// 	"message" => [
					// 		"token" => $firebaseToken,
					// 		"notification" => [
					// 			"body" => "bodyTest",
					// 			"title" => "titleTest",
					// 		],
					// 		"data" => [
					// 			"type" => 'expired'
					// 		]
					// 	]
					// ];

					// $response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);

					// $json_response = json_decode($response->getBody());

					// Log::info(isset($json_response) ? dd($response) : 'No response');

					// Log::info($subscriptionUserDetails->user_id);
					$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					
					if ($userDeviceToken) {
						$firebaseToken = $userDeviceToken->device_token;
						// Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
						$project = "purihealthapp";
	
						$httpClient = $this->client->authorize();
	
						// "notification" => [
						// 	"body" => "EXPIREDBODYTEST",
						// 	"title" => "EXPIREDTITLETEST",
						// ],
	
						$message = [
							"message" => [
								"token" => $firebaseToken,
								"data" => [
									"type" => "expired"
								]
							]
						];
	
						$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);
	
						$json_response = json_decode($response->getBody());
	
						// Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
	
						// $this->sendNotification($subscriptionUserDetails->user_id, 'expired');
					}
				}

				// if ($type == 2) {
				// 	$expiry_date = Carbon::createFromTimestampMs($subscriptionDetail->expiryTimeMillis)->format('Y-m-d H:i:s');
				// 	$subscriptionDetailsNew = Subscription::where('subscription_id', $purchaseToken)->where('plan', $subscriptionId)->where('status', 1)->first();
				// 	if (!empty($subscriptionDetailsNew)) {
				// 		if (isset($subscriptionDetail) && $subscriptionDetail->paymentState != null) {
				// 			if ($subscriptionDetail->paymentState == 1) {
				// 				$subscriptionDetailsNew->status = 1;
				// 			} else {
				// 				$subscriptionDetailsNew->status = 0;
				// 			}
				// 			$subscriptionDetailsNew->ends_at = $expiry_date;
				// 			$subscriptionDetailsNew->amount = $subscriptionDetail->priceAmountMicros / 1000000;
				// 			$subscriptionDetailsNew->save();

				// 			$subscriptionHistory = UserSubscriptionHistory::create([
				// 				'user_id' => $subscriptionDetailsNew->user_id,
				// 				'subscription_id' => $subscriptionDetailsNew->id,
				// 				'transaction_id' => $subscriptionDetailsNew->subscription_id,
				// 				'transaction_status' => $subscriptionDetailsNew->status,
				// 				'price' => $subscriptionDetail->priceAmountMicros / 1000000,
				// 				'currency' => $subscriptionDetail->priceCurrencyCode,
				// 				'transaction_response' => json_encode($subscriptionDetail),
				// 			]);

				// 			$user = $subscriptionDetailsNew->user_id;
				// 			$user = User::find($user);
				// 			$user->is_subscribe = 1;
				// 			$user->subscription_plan_id = $subscriptionDetailsNew->id;
				// 			$user->save();
				// 		}
				// 	}
				// } elseif ($type == 4) {
				// 	$expiry_date = Carbon::createFromTimestampMs($subscriptionDetail->expiryTimeMillis)->format('Y-m-d H:i:s');
				// 	if (isset($subscriptionDetail) && $subscriptionDetail->paymentState != null) {
				// 		if ($subscriptionDetail->paymentState == 1) {
				// 			$subscriptionDetails->status = 1;
				// 		} else {
				// 			$subscriptionDetails->status = 0;
				// 		}
				// 		$subscriptionDetails->ends_at = $expiry_date;
				// 		$subscriptionDetails->amount = $subscriptionDetail->priceAmountMicros / 1000000;
				// 		$subscriptionDetails->save();

				// 		$subscriptionHistory = UserSubscriptionHistory::create([
				// 			'user_id' => $subscriptionDetails->user_id,
				// 			'subscription_id' => $subscriptionDetails->id,
				// 			'transaction_id' => $subscriptionDetails->subscription_id,
				// 			'transaction_status' => $subscriptionDetails->status,
				// 			'price' => $subscriptionDetail->priceAmountMicros / 1000000,
				// 			'currency' => $subscriptionDetail->priceCurrencyCode,
				// 			'transaction_response' => json_encode($subscriptionDetail),
				// 		]);

				// 		$user = $subscriptionDetails->user_id;
				// 		$user = User::find($user);
				// 		$user->is_subscribe = 1;
				// 		$user->subscription_plan_id = $subscriptionDetails->id;
				// 		$user->save();
				// 	}
				// } elseif ($type == 3) {
				// 	if (isset($subscriptionDetail) && !is_null($subscriptionDetail->cancelReason)) {
				// 		$expiry_date = Carbon::createFromTimestampMs($subscriptionDetail->expiryTimeMillis)->format('Y-m-d H:i:s');
				// 		$subscriptionDetailsNew = Subscription::where('subscription_id', $purchaseToken)->where('plan', $subscriptionId)->where('status', 1)->first();

				// 		if (!empty($subscriptionDetailsNew)) {
				// 			if ($subscriptionDetail->cancelReason == 0) {
				// 				$cancel_date = Carbon::createFromTimestampMs($subscriptionDetail->userCancellationTimeMillis)->format('Y-m-d H:i:s');
				// 				$subscriptionDetailsNew->unsubscribe_date = $cancel_date;
				// 				$subscriptionDetailsNew->ends_at = $expiry_date;
				// 			} else {
				// 				$subscriptionDetailsNew->unsubscribe_date = $expiry_date;
				// 				$subscriptionDetailsNew->ends_at = $expiry_date;
				// 			}
				// 			$subscriptionDetailsNew->status = 2;
				// 			$subscriptionDetailsNew->save();

				// 			$subscriptionHistory = UserSubscriptionHistory::create([
				// 				'user_id' => $subscriptionDetailsNew->user_id,
				// 				'subscription_id' => $subscriptionDetailsNew->id,
				// 				'transaction_id' => $subscriptionDetailsNew->subscription_id,
				// 				'transaction_status' => $subscriptionDetailsNew->status,
				// 				'price' => $subscriptionDetail->priceAmountMicros / 1000000,
				// 				'currency' => $subscriptionDetail->priceCurrencyCode,
				// 				'transaction_response' => json_encode($subscriptionDetail),
				// 			]);

				// 			$user = $subscriptionDetails->user_id;
				// 			$user = User::find($user);
				// 			$user->is_subscribe = 1;
				// 			$user->subscription_plan_id = $subscriptionDetails->id;
				// 			$user->save();
				// 			/*\Mail::to($user->email)->send(new SubscriptionCancelMail($user,$subscriptionDetails));*/
				// 			/*\Mail::to('simone.delucaw@gmail.com')->send(new SubscriptionCancelMail($user,$subscriptionDetails));*/
				// 		}
				// 	}
				// } elseif ($type == 13) {
				// 	Log::info("expired");
				// 	Log::info($subscriptionDetail->cancelReason);
				// 	Log::info($purchaseToken);
				// 	if (isset($subscriptionDetail) && !is_null($subscriptionDetail->cancelReason)) {
				// 		$expiry_date = Carbon::createFromTimestampMs($subscriptionDetail->expiryTimeMillis)->format('Y-m-d H:i:s');
				// 		$subscriptionDetailsNew = Subscription::where('subscription_id',  $purchaseToken)->where('plan', $subscriptionId)->first();
				// 		Log::info("expired dsfdsf");
				// 		Log::info($subscriptionDetailsNew);
				// 		if (!empty($subscriptionDetailsNew)) {
				// 			if ($subscriptionDetail->cancelReason == 0) {
				// 				$cancel_date = Carbon::createFromTimestampMs($subscriptionDetail->userCancellationTimeMillis)->format('Y-m-d H:i:s');
				// 				$subscriptionDetailsNew->unsubscribe_date = $cancel_date;
				// 				$subscriptionDetailsNew->ends_at = $expiry_date;
				// 			} else {
				// 				$subscriptionDetailsNew->unsubscribe_date = $expiry_date;
				// 				$subscriptionDetailsNew->ends_at = $expiry_date;
				// 			}
				// 			$subscriptionDetailsNew->status = 3;
				// 			$subscriptionDetailsNew->save();

				// 			$subscriptionHistory = UserSubscriptionHistory::create([
				// 				'user_id' => $subscriptionDetailsNew->user_id,
				// 				'subscription_id' => $subscriptionDetailsNew->id,
				// 				'transaction_id' => $subscriptionDetailsNew->subscription_id,
				// 				'transaction_status' => $subscriptionDetailsNew->status,
				// 				'price' => $subscriptionDetail->priceAmountMicros / 1000000,
				// 				'currency' => $subscriptionDetail->priceCurrencyCode,
				// 				'transaction_response' => json_encode($subscriptionDetail),
				// 			]);

				// 			$user = $subscriptionDetailsNew->user_id;
				// 			$user = User::where('id', $user)->first();
				// 			$user->is_subscribe = 0;
				// 			$user->subscription_plan_id = null;
				// 			$user->save();
				// 			/*\Mail::to($user->email)->send(new SubscriptionCancelMail($user,$subscriptionDetails));
				// 									\Mail::to('simone.delucaw@gmail.com')->send(new SubscriptionCancelMail($user,$subscriptionDetails));*/
				// 		}
				// 	}
				// } else {
				// 	// if (isset($subscriptionDetail) && $subscriptionDetail->paymentState != null) {
				// 	//     if ($subscriptionDetail->paymentState == 1) {
				// 	//         $subscriptionDetails->status = 1;
				// 	//     } else {
				// 	//         $subscriptionDetails->status = 0;
				// 	//     }
				// 	//     $subscriptionDetails->save();
				// 	// } elseif (isset($subscriptionDetail) && !is_null($subscriptionDetail->cancelReason)) {
				// 	//     $expiry_date = Carbon::createFromTimestampMs($subscriptionDetail->expiryTimeMillis)->format('Y-m-d H:i:s');
				// 	//     Log::info("===============" . $subscriptionDetail->cancelReason . "================");
				// 	//     if ($subscriptionDetail->cancelReason == 0) {
				// 	//         $cancel_date = Carbon::createFromTimestampMs($subscriptionDetail->userCancellationTimeMillis)->format('Y-m-d H:i:s');
				// 	//         Log::info("===============" . $cancel_date . "================");
				// 	//         $subscriptionDetails->unsubscribe_date = $cancel_date;
				// 	//         $subscriptionDetails->ends_at = $expiry_date;
				// 	//     } else {
				// 	//         $subscriptionDetails->unsubscribe_date = $expiry_date;
				// 	//         $subscriptionDetails->ends_at = $expiry_date;
				// 	//     }
				// 	//     $subscriptionDetails->save();
				// 	// }
				// }
			} else {
				// Log::info('GooglePlay listenAndroid no subscriptionUserDetails');

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = 0;
				$subscriptionHistory->type = $type;
				$subscriptionHistory->user_subscription_id = 0;
				$subscriptionHistory->transaction_id = $subscriptionId;
				$subscriptionHistory->original_transaction_id = $purchaseToken;
				$subscriptionHistory->transaction_status = $subscriptionDetail->paymentState === 1;
				$subscriptionHistory->order_id = $subscriptionDetail->orderId;
				$subscriptionHistory->price = $subscriptionDetail->priceAmountMicros / 1000000;
				$subscriptionHistory->currency = $subscriptionDetail->priceCurrencyCode;
				$subscriptionHistory->transaction_time = $subscriptionDetail->purchaseTime || 0;
				$subscriptionHistory->transaction_response = json_encode($subscriptionDetail);
				$subscriptionHistory->save();
			}
		} else {
			// Log::info("subscriptionDetail not found");
		}
	}

	/**
	 * @OA\Post(
	 *     path="/api/pubsub-ios",
	 *     tags={"Subscription"},
	 *     summary="Listen for Apple events",
	 *     description="Listen for Apple events",
	 *     operationId="listenApple",
	 * 		 security={{"token": {}}},
	 *     @OA\Response(
	 *       response=200,
	 *       description="Apple Event data",
	 *     )
	 * )
	 */
	public function listenApple(Request $request) {
		// Log::info('AppStore listenApple method');
		// Log::info($request->all());
		$data = $request->all();

		if (isset($data['signedPayload'])) {
			// Log::info('AppStore listenApple isset($data[signedPayload])');

			$tokenParts = explode(".", $data['signedPayload']);
			$tokenHeader = base64_decode($tokenParts[0]);
			$tokenPayload = base64_decode($tokenParts[1]);
			$jwtHeader = json_decode($tokenHeader);
			$jwtPayload = json_decode($tokenPayload);
	
			// signed transaction info
			$signedTransactionInfo = explode(".", $jwtPayload->data->signedTransactionInfo);
			$signedTransactionInfoHeader =  base64_decode($signedTransactionInfo[0]);
			$signedTransactionInfoPayload =  base64_decode($signedTransactionInfo[1]);
			$signedTransactionInfoPayloadDecode = json_decode($signedTransactionInfoPayload);
	
			// signed renewal info
			$signedRenewalInfo = explode(".", $jwtPayload->data->signedRenewalInfo);
			$signedRenewalInfoHeader =  base64_decode($signedRenewalInfo[0]);
			$signedRenewalInfoPayload =  base64_decode($signedRenewalInfo[1]);
			$signedRenewalInfoPayloadDecode = json_decode($signedRenewalInfoPayload);

			$notificationType = $jwtPayload->notificationType;
	
			// Log::info('AppStore listenApple notificationType signedRenewalInfoPayload signedTransactionInfoPayload');
			// Log::info($notificationType);
			// Log::info($signedRenewalInfoPayload);
			// Log::info($signedTransactionInfoPayload);
	
			// Log::info('$signedTransactionInfoPayloadDecode');
			// Log::info($signedTransactionInfoPayloadDecode);

			// 		// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
			$original_transaction_id = $signedTransactionInfoPayloadDecode->originalTransactionId;
			$transaction_id = $signedTransactionInfoPayloadDecode->transactionId;
			$product_id = $signedTransactionInfoPayloadDecode->productId;
			$purchase_date = $signedTransactionInfoPayloadDecode->purchaseDate;
			$order_id = $signedTransactionInfoPayloadDecode->webOrderLineItemId;
			$plan_id = $signedTransactionInfoPayloadDecode->productId;
			$auto_renew_product_id = $signedRenewalInfoPayloadDecode->autoRenewProductId;
			$expiry_date_original = $signedTransactionInfoPayloadDecode->expiresDate;

			$currency = $signedTransactionInfoPayloadDecode->currency;
			$price = $signedTransactionInfoPayloadDecode->price;

			$expiry_date = Carbon::createFromTimestampMs($expiry_date_original)->format('Y-m-d H:i:s');
			// Log::info('$original_transaction_id => ' . $original_transaction_id);
			// Log::info('$transaction_id => ' . $transaction_id);
			// Log::info('$order_id => ' . $order_id);
			$auto_renew_status = $signedRenewalInfoPayloadDecode->autoRenewStatus;
	
			// Log::info("==============================================");
	
			// if ($jwtPayload->notificationType == 'SUBSCRIBED') {
			// 	$userSubscription = new UserSubscriptions();
			// 	$userSubscription->user_id = 0; //$userId;
			// 	$userSubscription->product_id = $product_id; //$firstLatestReceiptInfo['product_id'];
			// 	$userSubscription->subscription_id = $data['signedPayload']; //$token;
			// 	$userSubscription->original_transaction_id = $transaction_id; //$firstLatestReceiptInfo['original_transaction_id'];
			// 	$userSubscription->device_type = 'iOS'; //$deviceType;
			// 	$userSubscription->auto_renew = $auto_renew_status; //$elementRenewData['auto_renew_status'];
			// 	$userSubscription->ends_at = $expiry_date_original; //$firstLatestReceiptInfo['expires_date_ms'];
			// 	$userSubscription->status = 1;
			// 	$userSubscription->save();
	
			// 	Log::info('SUBSCRIBED STORE');
			// }
	
			// Log::info('AppStore listenApple $transaction_id');
			// Log::info($transaction_id);

			$subscriptionUserDetails = UserSubscriptions::where('original_transaction_id', $original_transaction_id)->latest()->first();
	
			$notifTypeInt = 0;
	
			switch ($notificationType) {
				case 'SUBSCRIBED':
					$notifTypeInt = 14;
					break;
				case 'DID_RENEW':
					$notifTypeInt = 15;
					break;
				case 'INTERACTIVE_RENEWAL':
					$notifTypeInt = 16;
					break;
				case 'DID_CHANGE_RENEWAL_STATUS':
					$notifTypeInt = 17;
					break;
				case 'DID_CHANGE_RENEWAL_PREF':
					$notifTypeInt = 18;
					break;
				case 'CANCEL':
					$notifTypeInt = 19;
					break;
				case 'EXPIRED':
					$notifTypeInt = 20;
					break;
			}
	
			if ($subscriptionUserDetails) {
				// Log::info('AppStore listenApple $subscriptionUserDetails');

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = $subscriptionUserDetails->user_id;
				$subscriptionHistory->type = $notifTypeInt; //$notificationType;
				$subscriptionHistory->user_subscription_id = $subscriptionUserDetails->id;
				$subscriptionHistory->transaction_id = $transaction_id; //$subscriptionId;
				$subscriptionHistory->original_transaction_id = $original_transaction_id;
				$subscriptionHistory->transaction_status = 1; //$subscriptionDetail->paymentState === 1;
				$subscriptionHistory->order_id = $order_id; //$subscriptionDetail->orderId;
				$subscriptionHistory->price = $price / 1000;
				$subscriptionHistory->currency = $currency;
				$subscriptionHistory->transaction_time = $purchase_date; //$subscriptionDetail->purchaseTime || 0;
				$subscriptionHistory->transaction_response = $signedTransactionInfoPayloadDecode->transactionId; // json_encode($subscriptionDetail);
				$subscriptionHistory->save();
	
				if ($jwtPayload->notificationType == 'SUBSCRIBED') {
					$subscriptionUserDetails->ends_at = $expiry_date_original;
					$subscriptionUserDetails->status = 1;
					$subscriptionUserDetails->save();

					// Log::info('SUBSCRIBED');
	
					// 				Log::info("inside did initial buy");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $transaction_id = $latest_receipt['original_transaction_id'];
					// 				// $plan_id = $latest_receipt['product_id'];
					// 				// $auto_renew_product_id = $request->auto_renew_product_id;
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->first();
					// 				Log::info($subscriptionDetails);
					// 				if (!empty($subscriptionDetails)) {
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->plan = $plan_id;
					// 						$subscriptionDetails->status = 1;
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $subscriptionDetails->amount,
					// 								'currency' => 'INR',
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
	
					// 						$user = $subscriptionDetails->user_id;
					// 						$user = User::where('id', $user)->first();
					// 						$user->is_subscribe = 1;
					// 						$user->subscription_plan_id = $subscriptionDetails->id;
					// 						$user->save();
	
					// 				}
				} elseif ($jwtPayload->notificationType == 'DID_RENEW') {
					$subscriptionUserDetails->ends_at = $expiry_date_original;
					$subscriptionUserDetails->save();
	
					// Log::info('DID_RENEW');
	
					// 				Log::info("inside did renew");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
	
					// 				// $transaction_id = $latest_receipt['original_transaction_id'];
					// 				// $plan_id = $latest_receipt['product_id'];
					// 				// $auto_renew_product_id = $request->auto_renew_product_id;
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->where('plan', $auto_renew_product_id)->first();
					// 				Log::info($subscriptionDetails);
					// 				if (!empty($subscriptionDetails)) {
					// 						$subscriptionDetail->status = 1;
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $subscriptionDetails->amount,
					// 								'currency' => 'INR',
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
	
					// 						$user = $subscriptionDetails->user_id;
					// 						$user = User::where('id', $user)->first();
					// 						$user->is_subscribe = 1;
					// 						$user->subscription_plan_id = $subscriptionDetails->id;
					// 						$user->save();
					// 				}
				} elseif ($jwtPayload->notificationType == 'INTERACTIVE_RENEWAL') {
					// Log::info('INTERACTIVE_RENEWAL');
	
					// 				Log::info("inside interactive renewal");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $old_receipt = $request->unified_receipt['latest_receipt_info'][1];
					// 				// $transaction_id = $latest_receipt['original_transaction_id'];
					// 				$old_plan_id = $signedTransactionInfoPayloadDecode->productId;
					// 				$new_product_id = $signedRenewalInfoPayloadDecode->autoRenewProductId;
					// 				$planPrice = SubscriptionPlan::where('product_id', $new_product_id)->first();
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
	
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->where('plan', $old_plan_id)->first();
					// 				if (!empty($subscriptionDetails)) {
	
					// 						$planCurrency = $planPrice->currencyIsoCode;
					// 						$planPrice = $planPrice->price;
	
					// 						$subscriptionDetails->amount = $planPrice;
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->plan = $new_product_id;
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $planPrice,
					// 								'currency' => $planCurrency,
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
					// 				}
				} elseif ($jwtPayload->notificationType == 'DID_CHANGE_RENEWAL_STATUS') {
					$subscriptionUserDetails->auto_renew = $auto_renew_status;
					$subscriptionUserDetails->save();
	
					// Log::info('DID_CHANGE_RENEWAL_STATUS');
	
					// Log::info($subscriptionUserDetails->user_id);
					$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					$firebaseToken = $userDeviceToken->device_token;
					// Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
					$project = "purihealthapp";
	
					$httpClient = $this->client->authorize();
	
					// "notification" => [
					// 	"body" => "CANCELBODYTEST",
					// 	"title" => "CANCELTITLETEST",
					// ],
	
					$finalData = "autoRenewStatus-" . $auto_renew_status;
	
					$message = [
						"message" => [
							"token" => $firebaseToken,
							"data" => [
								"type" => $finalData
							]
						]
					];
	
					$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);
	
					$json_response = json_decode($response->getBody());
	
					// Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
	
					// 				Log::info("inside did change renewal");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $transaction_id = $latest_receipt['original_transaction_id'];
					// 				// $plan_id = $latest_receipt['product_id'];
					// 				// $auto_renew_product_id = $request->auto_renew_product_id;
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				// $auto_renew_status = $request->auto_renew_status;
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->first();
					// 				Log::info($subscriptionDetails);
					// 				if (!empty($subscriptionDetails)) {
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->plan = $auto_renew_product_id;
					// 						if ($auto_renew_status == 0) {
					// 								$subscriptionDetails->status = 2;
					// 								$user = $subscriptionDetails->user_id;
					// 								$user = User::where('id', $user)->first();
					// 								$user->is_subscribe = 0;
					// 								$user->subscription_plan_id = null;
					// 								$user->save();
					// 						} else {
					// 								$user = $subscriptionDetails->user_id;
					// 								$user = User::where('id', $user)->first();
					// 								$user->is_subscribe = 1;
					// 								$user->subscription_plan_id = $subscriptionDetails->id;
					// 								$user->save();
					// 								$subscriptionDetails->status = 1;
					// 						}
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $subscriptionDetails->amount,
					// 								'currency' => 'INR',
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
					// 				}
				} elseif ($jwtPayload->notificationType == 'DID_CHANGE_RENEWAL_PREF') {
					// Log::info('DID_CHANGE_RENEWAL_PREF');
	
					// 				Log::info("inside did change renewal");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $pending_receipt = $request->unified_receipt['pending_renewal_info'][0];
					// 				// $transaction_id = $pending_receipt['original_transaction_id'];
					// 				// $plan_id = $pending_receipt['product_id'];
	
					// 				// $auto_renew_product_id = $pending_receipt['auto_renew_product_id'];
	
					// 				$planPrice = SubscriptionPlan::where('product_id', $auto_renew_product_id)->first();
	
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->first();
					// 				Log::info($subscriptionDetails);
					// 				if (!empty($subscriptionDetails)) {
	
					// 						$auto_renew_status = $signedRenewalInfoPayloadDecode->autoRenewStatus;
					// 						$planCurrency = $planPrice->currencyIsoCode;
					// 						$planPrice = $planPrice->price;
	
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->amount = $planPrice;
					// 						$subscriptionDetails->plan = $plan_id;
					// 						if ($auto_renew_status == 'false') {
					// 								$subscriptionDetails->status = 3;
					// 						} else {
					// 								$subscriptionDetails->status = 1;
					// 						}
					// 						if ($auto_renew_product_id != $subscriptionDetails->plan) {
					// 								$subscriptionDetails->plan = $auto_renew_product_id;
					// 						}
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $planPrice,
					// 								'currency' => $planCurrency,
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
	
					// 						$user = $subscriptionDetails->user_id;
					// 						$user = User::where('id', $user)->first();
					// 						$user->is_subscribe = 1;
					// 						$user->subscription_plan_id = $subscriptionDetails->id;
					// 						$user->save();
					// 				}
				} elseif ($jwtPayload->notificationType == 'CANCEL') {
					$subscriptionUserDetails->auto_renew = 0;
					$subscriptionUserDetails->save();
	
					// Log::info('CANCEL');
	
					// Log::info($subscriptionUserDetails->user_id);
					$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					$firebaseToken = $userDeviceToken->device_token;
					// Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
					$project = "purihealthapp";
	
					$httpClient = $this->client->authorize();
	
					// "notification" => [
					// 	"body" => "CANCELBODYTEST",
					// 	"title" => "CANCELTITLETEST",
					// ],
	
					$message = [
						"message" => [
							"token" => $firebaseToken,
							"data" => [
								"type" => "canceled"
							]
						]
					];
	
					$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);
	
					$json_response = json_decode($response->getBody());
	
					// Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
	
	
					// 				Log::info("inside cancel renewal");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $pending_receipt = $request->unified_receipt['pending_renewal_info'][0];
					// 				// $transaction_id = $pending_receipt['original_transaction_id'];
					// 				// $plan_id = $pending_receipt['product_id'];
					// 				// $auto_renew_product_id = $pending_receipt['auto_renew_product_id'];
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->first();
					// 				if (!empty($subscriptionDetails)) {
					// 						Log::info($expiry_date);
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->unsubscribe_date = $expiry_date;
					// 						$subscriptionDetails->status = 2;
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $subscriptionDetails->amount,
					// 								'currency' => 'INR',
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
	
					// 						$user = $subscriptionDetails->user_id;
					// 						$user = User::where('id', $user)->first();
					// 						$user->is_subscribe = 0;
					// 						$user->subscription_plan_id = null;
					// 						$user->save();
					// 				}
				} elseif ($jwtPayload->notificationType == 'EXPIRED') {
					$subscriptionUserDetails->status = 0;
					$subscriptionUserDetails->save();
	
					// Log::info('EXPIRED');
	
					// Log::info($subscriptionUserDetails->user_id);
					$userDeviceToken = User::find($subscriptionUserDetails->user_id);
					$firebaseToken = $userDeviceToken->device_token;
					// Log::info(isset($firebaseToken) ? print_r($firebaseToken, true) : 'No response');
					$project = "purihealthapp";
	
					$httpClient = $this->client->authorize();
	
					// "notification" => [
					// 	"body" => "CANCELBODYTEST",
					// 	"title" => "CANCELTITLETEST",
					// ],
	
					$message = [
						"message" => [
							"token" => $firebaseToken,
							"data" => [
								"type" => "expired"
							]
						]
					];
	
					$response = $httpClient->post("https://fcm.googleapis.com/v1/projects/$project/messages:send", ['json' => $message]);
	
					$json_response = json_decode($response->getBody());
	
					// Log::info(isset($json_response) ? print_r($json_response, true) : 'No response');
					// 				Log::info("inside cancel renewal");
					// 				// $latest_receipt = $request->unified_receipt['latest_receipt_info'][0];
					// 				// $pending_receipt = $request->unified_receipt['pending_renewal_info'][0];
					// 				// $transaction_id = $pending_receipt['original_transaction_id'];
					// 				// $plan_id = $pending_receipt['product_id'];
					// 				// $auto_renew_product_id = $pending_receipt['auto_renew_product_id'];
					// 				// $expiry_date = $latest_receipt['expires_date_ms'];
					// 				// $expiry_date = Carbon::createFromTimestampMs($expiry_date)->format('Y-m-d H:i:s');
					// 				$subscriptionDetails = Subscription::where('subscription_id', $transaction_id)->first();
					// 				if (!empty($subscriptionDetails)) {
					// 						Log::info($expiry_date);
					// 						$subscriptionDetails->ends_at = $expiry_date;
					// 						$subscriptionDetails->unsubscribe_date = $expiry_date;
					// 						$subscriptionDetails->status = 3;
					// 						$subscriptionDetails->save();
	
					// 						$subscriptionHistory = UserSubscriptionHistory::create([
					// 								'user_id' => $subscriptionDetails->user_id,
					// 								'subscription_id' => $subscriptionDetails->id,
					// 								'transaction_id' => $subscriptionDetails->subscription_id,
					// 								'transaction_status' => $subscriptionDetails->status,
					// 								'price' => $subscriptionDetails->amount,
					// 								'currency' => 'INR',
					// 								'transaction_response' => json_encode($request->all()),
					// 						]);
	
					// 						$user = $subscriptionDetails->user_id;
					// 						$user = User::where('id', $user)->first();
					// 						$user->is_subscribe = 0;
					// 						$user->subscription_plan_id = null;
					// 						$user->save();
					// 				}
				} else {
					// 				Log::info("====================Notification Type==========");
					// 				Log::info("===============================================");
					// 				Log::info($jwtPayload->notificationType);
					// 				Log::info("===================================");
				}
			} else {
				// Log::info('AppStore listenApple no $subscriptionUserDetails');

				$subscriptionHistory = new SubscriptionsHistory();
				$subscriptionHistory->user_id = 0;
				$subscriptionHistory->type = $notifTypeInt; //$notificationType;
				$subscriptionHistory->user_subscription_id = 0;
				$subscriptionHistory->transaction_id = $transaction_id; //$subscriptionId;
				$subscriptionHistory->original_transaction_id = $original_transaction_id;
				$subscriptionHistory->transaction_status = 1; //$subscriptionDetail->paymentState === 1;
				$subscriptionHistory->order_id = $order_id; //$subscriptionDetail->orderId;
				$subscriptionHistory->price = $price / 1000;
				$subscriptionHistory->currency = $currency;
				$subscriptionHistory->transaction_time = $purchase_date; //$subscriptionDetail->purchaseTime || 0;
				$subscriptionHistory->transaction_response = $signedTransactionInfoPayloadDecode->transactionId; // json_encode($subscriptionDetail);
				$subscriptionHistory->save();
			}
		} else {
			// Log::info('AppStore listenApple no signedPayload');
		}
	}
}

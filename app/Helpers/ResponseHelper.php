<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ResponseHelper {

  public static function response($status, $message, $data = array()) {
    if (empty($data)) {
      $data = array();
    }
    return ['status' => $status, 'message' => $message, 'data' => $data];
  }

  private static function firbaseLink($request) {
    $response = Http::withHeaders([
      'content-type' => 'application/json'
    ])->post(
      'https://firebasedynamiclinks.googleapis.com/v1/shortLinks?key=' . env('FIREBASE_KEY'),
      json_decode($request, true)
    );

    return json_decode($response->body())->shortLink;
  }

  public static function generateForgetPasswordDeepLink($token) {
    $request = '{ 
      "dynamicLinkInfo": {
        "domainUriPrefix": "https://puri.page.link",
        "link": "' . env('APP_WEB_URL') . '/reset-password?token=' . $token . '&screen=resetPassword",
        "androidInfo": {
          "androidPackageName": "com.puriapp"
        },
        "iosInfo": {
          "iosBundleId": "com.puriapp"
        }
      }
    }';
    return ResponseHelper::firbaseLink($request);
  }

  public static function generateVerificationDeepLink($token) {
    $request = '{ 
      "dynamicLinkInfo": {
        "domainUriPrefix": "https://puri.page.link",
        "link": "' . env('APP_URL') . '/app/verify?token=' . $token . '&screen=emailVerify",
        "androidInfo": {
          "androidPackageName": "com.puriapp"
        },
        "iosInfo": {
          "iosBundleId": "com.puriapp"
        }
      }
    }';
    
    return ResponseHelper::firbaseLink($request);
  }
}

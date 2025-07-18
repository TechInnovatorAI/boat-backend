<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class ResponseHelper
{
     
     //  Standard API response
     
    public static function response($status, $message, $data = [])
    {
        return [
            'status'  => $status,
            'message' => $message,
            'data'    => $data ?? []
        ];
    }

    /**
     * Generate a universal deeplink (Laravel /deeplink/{type} route)
     * 
     * @param string $type   (e.g. reset-password, verify, profile/123)
     * @param array  $params (query params like token, screen, etc.)
     * @return string Full deeplink URL
     */
    public static function generateDeeplink($type, $params = [])
    {
        $baseUrl = rtrim(env('APP_URL'), '/'); 
        $query   = !empty($params) ? '?' . http_build_query($params) : '';

        return "{$baseUrl}/deeplink/{$type}{$query}";
    }

   
     //  Forget password deep link
     
    public static function generateForgetPasswordDeepLink($token)
    {
        return [
            'deeplink_url' => self::generateDeeplink('reset-password', [
                'token'  => $token,
                'screen' => 'resetPassword'
            ]),
            'token' => $token
        ];
    }

     
    //  Email verification deep link
      
    public static function generateVerificationDeepLink($token)
    {
        return [
            'deeplink_url' => self::generateDeeplink('verify', [
                'token'  => $token,
                'screen' => 'emailVerify'
            ]),
            'token' => $token
        ];
    }
 
     //  Generic universal deep link
  
    public static function generateUniversalDeepLink($path, $params = [])
    {
        return [
            'deeplink_url' => self::generateDeeplink($path, $params),
            'path'         => $path,
            'params'       => $params
        ];
    }
    
    /**
     * Legacy Firebase method  
     * 
     * @param string $request
     * @return string
     */
    private static function firbaseLink($request) {
        $response = Http::withHeaders([
            'content-type' => 'application/json'
        ])->post(
            'https://firebasedynamiclinks.googleapis.com/v1/shortLinks?key=' . env('FIREBASE_KEY'),
            json_decode($request, true)
        );

        return json_decode($response->body())->shortLink;
    }

//   public static function generateForgetPasswordDeepLink($token) {
//     $request = '{ 
//       "dynamicLinkInfo": {
//         "domainUriPrefix": "https://puri.page.link",
//         "link": "' . env('APP_URL') . '/reset-password?token=' . $token . '&screen=resetPassword",
//         "androidInfo": {
//           "androidPackageName": "com.puriapp"
//         },
//         "iosInfo": {
//           "iosBundleId": "com.puriapp"
//         }
//       }
//     }';
//     return ResponseHelper::firbaseLink($request);
//   }

//   public static function generateVerificationDeepLink($token) {
//     $request = '{ 
//       "dynamicLinkInfo": {
//         "domainUriPrefix": "https://puri.page.link",
//         "link": "' . env('APP_URL') . '/app/verify?token=' . $token . '&screen=emailVerify",
//         "androidInfo": {
//           "androidPackageName": "com.puriapp"
//         },
//         "iosInfo": {
//           "iosBundleId": "com.puriapp"
//         }
//       }
//     }';
    
//     return ResponseHelper::firbaseLink($request);
//   }
}


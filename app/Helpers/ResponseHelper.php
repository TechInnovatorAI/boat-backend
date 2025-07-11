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

    /**
     * Generate custom deep link for password reset
     * 
     * @param string $token
     * @return array
     */
   public static function generateForgetPasswordDeepLink($token) {
    // Custom scheme deep link
    $customSchemeLink = "cat0app://reset-password?token=" . $token . "&screen=resetPassword";
    
    // HTTPS deep link (for web fallback)
    $httpsLink = "https://cat0app.com/reset-password?token=" . $token . "&screen=resetPassword";
    
    // Web fallback URL  
    $webFallbackUrl = env("APP_URL"). '/app/reset-password?token=' . $token . '&screen=resetPassword';
    
    return [
        'custom_scheme' => $customSchemeLink,
        'https_link' => $httpsLink,
        'web_fallback' => $webFallbackUrl,
        'redirect_url' => $webFallbackUrl, // Add this for easy access
        'token' => $token
    ];
}
public function appResetPassword(Request $request)
{
    $token = $request->query('token');
    $screen = $request->query('screen', 'resetPassword');
    
    if (!$token) {
        $customScheme = "cat0app://reset-password?screen=" . urlencode($screen) . "&valid=false&error=missing_token";
        $fallbackUrl = env("APP_URL") . "/reset-password/?valid=false&error=missing_token";

        return response()->view('deeplink', [
            'customScheme' => $customScheme,
            'fallbackUrl' => $fallbackUrl,
            'type' => 'reset-password',
            'token' => null,
            'screen' => $screen,
            'valid' => false,
            'message' => 'Missing reset token. Please request a new password reset.'
        ]);
    }

    // For now, just serve the redirect page (you can add token validation later)
    $customScheme = "cat0app://reset-password?token=" . urlencode($token) . "&screen=" . urlencode($screen) . "&valid=true";
    $fallbackUrl = env("APP_URL") . "/reset-password/?token=" . urlencode($token) . "&valid=true";

    return response()->view('deeplink', [
        'customScheme' => $customScheme,
        'fallbackUrl' => $fallbackUrl,
        'type' => 'reset-password',
        'token' => $token,
        'screen' => $screen,
        'valid' => true,
        'message' => 'Opening app to reset your password...'
    ]);
}
    /**
     * Generate custom deep link for email verification
     * 
     * @param string $token
     * @return array
     */
    public static function generateVerificationDeepLink($token) {
        // Custom scheme deep link
        $customSchemeLink = "cat0app://verify?token=" . $token . "&screen=emailVerify";
        
        // HTTPS deep link (for web fallback)
        $httpsLink = "https://cat0app.com/verify?token=" . $token . "&screen=emailVerify";
        
        // Web fallback URL 
        $webFallbackUrl =  env("APP_URL"). '/app/verify?token=' . $token . "&screen=emailVerify";
        
        return [
            'custom_scheme' => $customSchemeLink,
            'https_link' => $httpsLink,
            'web_fallback' => $webFallbackUrl,
            'token' => $token
        ];
    }

    /**
     * Generate profile deep link
     * 
     * @param string $userId
     * @param array $queryParams
     * @return array
     */
    public static function generateProfileDeepLink($userId, $queryParams = []) {
        $queryString = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
        
        $customSchemeLink = "cat0app://profile/" . $userId . "?source=backend" . $queryString;
        $httpsLink = "https://cat0app.com/profile/" . $userId . "?source=backend" . $queryString;
        $webFallbackUrl = env('APP_URL') . '/profile/' . $userId . $queryString;
        
        return [
            'custom_scheme' => $customSchemeLink,
            'https_link' => $httpsLink,
            'web_fallback' => $webFallbackUrl,
            'user_id' => $userId
        ];
    }

    /**
     * Generate product/content deep link
     * 
     * @param string $productId
     * @param array $queryParams
     * @return array
     */
    public static function generateProductDeepLink($productId, $queryParams = []) {
        $queryString = !empty($queryParams) ? '&' . http_build_query($queryParams) : '';
        
        $customSchemeLink = "cat0app://product/" . $productId . "?source=backend" . $queryString;
        $httpsLink = "https://cat0app.com/product/" . $productId . "?source=backend" . $queryString;
        $webFallbackUrl = env('APP_URL') . '/product/' . $productId . $queryString;
        
        return [
            'custom_scheme' => $customSchemeLink,
            'https_link' => $httpsLink,
            'web_fallback' => $webFallbackUrl,
            'product_id' => $productId
        ];
    }

    /**
     * Generate universal deep link with smart fallback
     * 
     * @param string $path
     * @param array $queryParams
     * @return array
     */
    public static function generateUniversalDeepLink($path, $queryParams = []) {
        // Ensure path starts with /
        $path = '/' . ltrim($path, '/');
        
        $queryString = !empty($queryParams) ? '?' . http_build_query($queryParams) : '';
        
        $customSchemeLink = "cat0app://" . ltrim($path, '/') . $queryString;
        $httpsLink = "https://cat0app.com" . $path . $queryString;
        $webFallbackUrl = env('APP_URL') . $path . $queryString;
        
        return [
            'custom_scheme' => $customSchemeLink,
            'https_link' => $httpsLink,
            'web_fallback' => $webFallbackUrl,
            'path' => $path,
            'query_params' => $queryParams
        ];
    }

    /**
     * Generate deep link for sharing (includes both mobile and web)
     * 
     * @param string $type (profile, product, content, etc.)
     * @param string $id
     * @param array $additionalParams
     * @return array
     */
    public static function generateShareableDeepLink($type, $id, $additionalParams = []) {
        $baseParams = [
            'source' => 'share',
            'utm_medium' => 'app',
            'utm_campaign' => 'user_share'
        ];
        
        $queryParams = array_merge($baseParams, $additionalParams);
        $queryString = '?' . http_build_query($queryParams);
        
        $path = "/{$type}/{$id}";
        
        return [
            'custom_scheme' => "cat0app://" . ltrim($path, '/') . $queryString,
            'https_link' => "https://cat0app.com" . $path . $queryString,
            'web_fallback' => env('APP_URL') . $path . $queryString,
            'share_text' => self::generateShareText($type, $id),
            'type' => $type,
            'id' => $id
        ];
    }

    /**
     * Generate share text based on content type
     * 
     * @param string $type
     * @param string $id
     * @return string
     */
    private static function generateShareText($type, $id) {
        switch ($type) {
            case 'profile':
                return "Check out this profile on " . env('APP_NAME') . "!";
            case 'product':
                return "Check out this amazing product on " . env('APP_NAME') . "!";
            default:
                return "Check this out on " . env('APP_NAME') . "!";
        }
    }

    /**
     * Legacy Firebase method (keep for backward compatibility during transition)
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


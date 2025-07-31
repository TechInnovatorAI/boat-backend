<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Routing\Controller;
use \Firebase\JWT\JWT;
use \Firebase\JWT\JWK;
use Illuminate\Support\Facades\Log;

class SocialiteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/auth/{provider}/",
     *     tags={"Socialite"},
     *     summary="Redirect to socialite",
     *     description="Redirect to socialite",
     *     operationId="redirectToSocialite",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Redirect to socialite",
     *     )
     * )
     */
    public function redirectToSocialite($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * @OA\Get(
     *     path="/api/auth/{provider}/callback",
     *     tags={"Socialite"},
     *     summary="Handle socialite callback",
     *     description="Handle socialite callback",
     *     operationId="handleSocialiteCallback",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Handle socialite callback",
     *     )
     * )
     */
    public function handleSocialiteCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->stateless()->user();

            // $user = Socialite::driver($provider)->user();

            $findUser = User::where($provider . '_id', $user->id)->first();

            if ($findUser) {

                Auth::login($findUser);

                return $findUser;
                // return redirect('/home');
            } else {
                $newUser = User::create([
                    'first_name' => $user->name,
                    'last_name' => $user->name,
                    // 'profile_img' => $user->avatar,
                    'email' => $user->email,
                    $provider . '_id' => $user->id,
                    'password' => encrypt('123456dummy')
                ]);

                Auth::login($newUser);

                return $newUser;
                // return redirect('/dashboard');
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function handleApple(Request $request)
    {
        $data = $request->all();
        Log::info('Apple auth request', request()->all());


        if ($data['device_type'] === 'iOS') {
            $client_id = 'com.cat0.app';
        } else {
            $client_id = 'com.cat0app'; // e.g., com.cat0app.web (Service ID)
            config(['services.apple.redirect' => env('APP_WEBAPP_URL')]);
        }
        // if ($data['device_type'] === 'Web') {
        //     $client_id = 'com.cat0app';
        //     config(['services.apple.redirect' => env('APP_WEBAPP_URL')]);
        // }

        config(['services.apple.client_id' => $client_id]);

        $private_key = str_replace("\\n", "\n", env('APPLE_PRIVATE_KEY'));

        // $keyfile="app/AuthKey_734FLVTYHX.p8";
        // $private_key = openssl_pkey_get_private($keyfile);

        $teamId = env('APPLE_TEAM_ID');
        $kid = env('APPLE_KEY_ID');

        $payload = [
            "iss" => $teamId,
            "iat" => strtotime('now'),
            "exp" => strtotime('+60days'),
            "aud" => 'https://appleid.apple.com',
            "sub" => $client_id
        ];

        $client_secret = JWT::encode($payload, $private_key, 'ES256', $kid);

        config(['services.apple.client_secret' => $client_secret]);

        $socialiteApple = Socialite::driver('apple')->getAccessTokenResponse($data['token']);

        $idToken = $socialiteApple['id_token'];

        $header_base_64 = explode('.', $idToken)[0];
        $kid = (JWT::jsonDecode(JWT::urlsafeB64Decode($header_base_64)))->kid;

        $apple_jwk_keys = json_decode(file_get_contents("https://appleid.apple.com/auth/keys"), null, 512, JSON_OBJECT_AS_ARRAY);

        $public_key = (JWK::parseKeySet($apple_jwk_keys))[$kid];
        $parsed_id_token = JWT::decode($idToken, $public_key);

        return $parsed_id_token;
    }

    public function callbackApple(Request $request)
    {
        $code = $request->code;
        $token = $request->id_token;

        return Redirect::to("intent://callback?code=" . $code . "&id_token=" . $token . "#Intent;package=com.cat0.app;scheme=signinwithapple;end", 307);
    }
}

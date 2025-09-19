<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserSettings;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Mail\ForgotPassword;
use App\Mail\Verification;
use \Crypt;
use Redirect;
use Illuminate\Support\Str;
use App\Helpers\ResponseHelper;
use App\Helpers\MailwizzHelper;
use App\Models\AppConfiguration;
use App\Models\Diagnose;
use Illuminate\Support\Facades\Log;

// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $appStatus = AppConfiguration::where('key', 'app_status')->get()->first();

            if (!$appStatus['value']) {
                $apiMessage = 'App in maintenance mode';

                $payload = [
                    'status' => false,
                    'message' => $apiMessage,
                    'data' => [],
                    'type' => 'maintenanceMode'
                ];

                return response()->json($payload, 503);
            }

            return $next($request);
        });
    }

    public function api_response($data, $success = true, $message = null, $status = 200, $type = null)
    {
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

    public function notLoggedIn()
    {
        $apiMessage = 'User is not logged in';

        $payload = [
            'status' => false,
            'message' => $apiMessage,
            'data' => [],
            'type' => 'invalidCredential'
        ];

        return $payload;
    }

    /**
     * @OA\Post(
     *     path="/api/register",
     *     tags={"Auth"},
     *     summary="Register a new account",
     *     description="Register a new account",
     *     operationId="register",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email", "password"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           ),
     *           @OA\Property(
     *             property="password",
     *             description="Password",
     *             type="password",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Email is available.",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="Email is not available."
     *     ),
     * )
     */
    public function register(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors(), 422, 'entityMissing');
        }

        if (!empty($request->email)) {
            $user = User::where('email', $request->email)->get()->toArray();

            if (!empty($user)) {
                $apiMessage = trans('Email already exist.');

                return $this->api_response([], false, $apiMessage, 422, 'accountExist');
            }

            try {
                $verify_token = base64_encode(Str::random(40));

                /* Deprecated - no longer supported by firebase - REPLACE WITH NEW APPROACH
                $shortLink = ResponseHelper::generateVerificationDeepLink($verify_token);
                */

                $user = new User;
                $user->email = $request->email;
                $user->password = bcrypt($request->password);
                $user->verify_token = $verify_token;
                $user->device_token = $request->device_token;
                $user->signin_method = 'basic';

                /* deprecated - user_login field is replaced with email
                $explode = explode("@", $request->email);
                if (isset($explode[0])) {
                    $user->user_login = $explode[0];
                }
                 */

                $saveUser = $user->save();

                $token = $user->createToken('API Register')->accessToken;

                $userSettings = new UserSettings;
                $userSettings->user_id = $user->id;
                $saveUserSettings = $userSettings->save();

                /* deprecated - mailwizz server not implemented / mailing solution to be evaluated
                $subscriber = MailwizzHelper::addSubscriber($user->ID);
                if (!empty($subscriber)) {
                    $subscriber = json_decode($subscriber, true);
                    if (isset($subscriber['data']['record']['subscriber_uid'])) {
                        $user->subscriber_id = $subscriber['data']['record']['subscriber_uid'];
                        $user->save();
                    }
                }
                 Mail::to(trim($request->email))->send(new Verification($shortLink));
                */
                $deepLink = ResponseHelper::generateVerificationDeepLink($verify_token);

// Send email with the deep link
Mail::raw("
Hello!

Welcome to " . env('APP_NAME', 'PURI') . "!

Please verify your email address by clicking one of the links below:
 
Web Browser: {$deepLink['deeplink_url']}

This link will expire in 24 hours.

Best regards,
" . env('APP_NAME', 'PURI') . " Team
", function ($message) use ($request) {
    $message->to($request->email)
            ->subject('Welcome! Please Verify Your Email - ' . env('APP_NAME', 'PURI'));
});

            } catch (\Throwable $e) {
                Log::error($e->getMessage() . " Line no:" . $e->getLine() . " File:" . $e->getFile());
                return $this->api_response([], false, 'Internal error occurred. Please contact administrator.', 500);
            }

            if (isset($saveUser) && isset($saveUserSettings)) {
                $apiMessage = trans('User registered successfully. Please validate your email.');

                unset($user->password);

                return $this->api_response(['user' => $user, 'token' => $token], true, $apiMessage, 200);
            } else {
                $apiMessage = trans('User registration failed.');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }
        }
    }

    /**
     * @OA\Post(
     *     path="/api/resend-email-verification",
     *     tags={"Auth"},
     *     summary="Resend email verification",
     *     description="Resend email verification if invitation expired",
     *     operationId="resendEmailVerification",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Verification email sent. Please validate your email.",
     *     ),
     *     @OA\Response(
     *       response=500,
     *       description="Internal error occurred. Please contact administrator."
     *     ),
     * )
     */
    public function resendEmailVerification(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors(), 422, 'error');
        }

        if (!empty($request->email)) {
            $user = User::where('email', $request->email)->first();

            if (empty($user)) {
                $apiMessage = trans('Email not exist.');
                return $this->api_response([], false, $apiMessage, 200);
            }
            if (!empty($user->email_verified_at)) {
                $apiMessage = trans('Email already verified.');
                return $this->api_response([], false, $apiMessage, 200);
            }
            try {
               // $verify_token = $user->verify_token;
               // $shortLink = ResponseHelper::generateVerificationDeepLink($verify_token);
                 $verify_token = $user->verify_token;
            $deepLink = ResponseHelper::generateVerificationDeepLink($verify_token);

            // Send raw email with deep link
            Mail::raw("
Hello!

Please verify your email address by clicking one of the links below:

Web Browser: {$deepLink['deeplink_url']}

This link will expire in 24 hours.

Best regards,
" . env('APP_NAME', 'PURI') . " Team
            ", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Verify Your Email Address - ' . env('APP_NAME', 'PURI'));
            });
               // Mail::to(trim($request->email))->send(new Verification($shortLink));
            } catch (\Throwable $e) {
                Log::error($e->getMessage() . " Line no:" . $e->getLine() . " File:" . $e->getFile());
                return $this->api_response([], false, 'Internal error occurred. Please contact administrator.', 500);
            }
            $apiMessage = trans('Verification email sent. Please validate your email.');

            unset($user->password);

            return $this->api_response(['user' => $user,'deep_link' => $deepLink], true, $apiMessage, 200);
        }
    }

   public function verify(Request $request)
{
    $token = $request->query('token');
    $screen = $request->query('screen', 'emailVerify');

    if (!$token) {
        return Redirect::to(env("APP_WEB_URL") . "/verify/?verified=false&error=missing_token");
    }

    $user = User::where('verify_token', $token)->first();

    if (!empty($user)) {
        // Verify the user
        // $user->verify_token = null;
        // $user->email_verified_at = now();
        // $user->save();

        // Instead of redirecting to web, serve deep link redirect page
        $customScheme = "cat0app://verify?token=" . urlencode($token) . "&screen=" . urlencode($screen) . "&verified=true";
        $fallbackUrl = env("APP_WEB_URL") . "/verify/?verified=true";

        return response()->view('deeplink', [
            'customScheme' => $customScheme,
            'fallbackUrl' => $fallbackUrl,
            'type' => 'verify',
            'token' => $token,
            'screen' => $screen,
            'verified' => true,
            'message' => 'Email verified successfully! Opening app...'
        ]);
    }

    // Token invalid/expired - also serve deep link redirect page
    $customScheme = "cat0app://verify?token=" . urlencode($token) . "&screen=" . urlencode($screen) . "&verified=false";
    $fallbackUrl = env("APP_WEB_URL") . "/verify/?verified=false";

    return response()->view('deeplink', [
        'customScheme' => $customScheme,
        'fallbackUrl' => $fallbackUrl,
        'type' => 'verify',
        'token' => $token,
        'screen' => $screen,
        'verified' => false,
        'message' => 'Invalid or expired verification link. Please try again.'
    ]);
}

    /**
     * @OA\Post(
     *     path="/api/email-verify",
     *     tags={"Auth"},
     *     summary="Verify email",
     *     description="Verify email by verify_token session variable",
     *     operationId="emailVerify",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Your email has been successfully verified.",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="Invalid or expired token."
     *     ),
     * )
     */
    public function emailVerify()
    {
        $token = $_GET['token'];
        $user = User::where('verify_token', $token)->first();

        if (!empty($user)) {
            $user->verify_token = null;
            $user->email_verified_at = now();
            $user->save();

            $generatedToken = $user->createToken('API Email Verified')->accessToken;

            $apiMessage = trans('Your email has been successfully verified.');

            return $this->api_response([
                "token" => $generatedToken
            ], false, $apiMessage, 200);
        }

        $apiMessage = trans('Invalid or expire token.');

        return $this->api_response([], false, $apiMessage, 422, 'error');
    }

    public function checkEmailVerify()
    {
        $currentUser = auth('api')->user();

        if ($currentUser) {
            $currentUserEmail = $currentUser->email;

            $userCount = User::where([['email', '=', $currentUserEmail]])->get();

            if (empty($userCount) || count($userCount) === 0) {
                $apiMessage = trans('Email does not exist in our database.');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }

            $user = $userCount[0];

            if ($user->email_verified_at) {
                unset($user->password);

                $apiMessage = trans('Email is verified.');
                $user['emailVerified'] = true;

                return $this->api_response(['user' => $user], true, $apiMessage, 200);
            } else {
                unset($user->password);

                $apiMessage = trans('Email is not verified yet.');
                $user['emailVerified'] = false;

                return $this->api_response(['user' => $user], false, $apiMessage, 422, 'error');
            }
        } else {
            $apiMessage = trans('Please use a valid auth token.');

            return $this->api_response([], false, $apiMessage, 422, 'error');
        }
    }

    /**
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Auth"},
     *     summary="Login into an existing account",
     *     description="Login into an existing account",
     *     operationId="login",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email", "password", "device_type"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           ),
     *           @OA\Property(
     *             property="password",
     *             description="Password",
     *             type="password",
     *           ),
     *           @OA\Property(
     *             property="device_type",
     *             description="Device Type (eg. iOS, Android)",
     *             type="string",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Sign in successfully.",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="Incorrect details. Please try again."
     *     ),
     * )
     */
    public function login(Request $request)
    {
// TO DO: remove commented (codrin) code after testing.
//        $input = $request->all();
//        $validator = Validator::make($input, [
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
            'device_type' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors()->first(), 422, 'entityMissing');
        } else {
            // $userCount = User::where([['email', '=', $request->email]])->get(); Returns collection NOT single user
            // model
            $user = User::where('email', $request->email)->first(); // returns single user model

            // if (empty($userCount) || count($userCount) === 0) {
            if (!$user) {
                $apiMessage = trans('Incorrect email. Please try again.');
                return $this->api_response([], false, $apiMessage, 422, 'invalidCredential');
            }

            // $user = $userCount[0];
            if ($user->signin_method !== 'basic') {
                $apiMessage = trans('This account exists with a different login method.');
                return $this->api_response([], false, $apiMessage, 422, 'ssoAccountExist');
            }

            // if ($user->password !== bcrypt($request->password)) {
            if (!Hash::check($request->password, $user->password)) {
                $apiMessage = trans('Incorrect pw details. Please try again.');
                return $this->api_response([], false, $apiMessage, 422, 'invalidCredential');
            }

            if ($user->status === 0) { // TO DO investigate why we have a status === 0 that can be found via an email
                //. i.e. if status = 0 THEN account should/must be deleted?
                $apiMessage = trans('This account is deactivated.');
                return $this->api_response([], false, $apiMessage, 422, 'accountDeactivated');
            }

            $token = $user->createToken('API Login - ' . $request->device_type)->accessToken;

            $user->device_token = $request->device_token;
            $user->save();

         //   $user->medical_condition = Diagnose::where('user_id', $user->id)->get();

// remove special case of bypassing email verification for wordpress: if ($user->email_verified_at || $request->device_type ==='wordpress') {
            if ($user->email_verified_at) { //allowed to proceed IF email verified
                unset($user->password); // remove PW from $user object before API response.
                $apiMessage = trans('Sign in successful.');
                return $this->api_response(['user' => $user, 'token' => $token], true, $apiMessage, 200);
            } else {
                $apiMessage = trans('Please validate your email first.');
                return $this->api_response([], false, $apiMessage, 200);
            }
        }
    }

    /**
     * @OA\Post(
     *     path="/api/login-sso",
     *     tags={"Auth"},
     *     summary="Login into an existing account via SSO",
     *     description="Login into an existing account via SSO",
     *     operationId="loginSSO",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email", "username", "device_type", "provider", "token"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           ),
     *           @OA\Property(
     *             property="username",
     *             description="Username",
     *             type="string",
     *           ),
     *           @OA\Property(
     *             property="provider",
     *             description="Provider (eg. Google, Facebook, Apple)",
     *             type="string",
     *           ),
     *           @OA\Property(
     *             property="token",
     *             description="Unique auth token",
     *             type="string",
     *           ),
     *           @OA\Property(
     *             property="device_type",
     *             description="Device Type (eg. iOS, Android)",
     *             type="string",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="SSO Sign in successfully.",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="User SSO registration failed."
     *     ),
     * )
     */
    public function loginSSO(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'email' => 'required|email',
            // 'username' => 'required',
            'provider' => 'required',
            'token' => 'required',
            // 'access_token' => 'required',
            'device_type' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors()->first(), 422, 'entityMissing');
        } else {
            $userCount = User::where('email', $request->email)->orWhere('social_temp_email', $request->email)->orWhere('social_id', $request->token)->get();

            // User does not exists
            if (empty($userCount) || count($userCount) === 0) {
                $user = new User;

                if ($request->apple_hidden) {
                    $user->email = $request->email;
                // TODO: delete social_temp_email from controller and delete from DB
                //  $user->social_temp_email = $request->email;
                } else {
                    $user->email = $request->email;
                }
                if ($request->username) {
                    $user->first_name = $request->username;
                    $user->user_login = $request->username;
                }
                if ($request->first_name) {
                    $user->first_name = $request->first_name;
                }
                if ($request->last_name) {
                    $user->last_name = $request->last_name;
                }
                $user->profile_img = $request->profile_picture;
                $user->signin_method = $request->provider;
                $user->device_token = $request->device_token;

                $user->social_id = $request->token;
                $user->email_verified_at = now();

                // switch ($request->provider) {
                //   case 'google':
                //     $user->google_id = $request->token;
                //     break;
                //   case 'facebook':
                //     $user->facebook_id = $request->token;
                //     break;
                //   case 'apple':
                //     $user->apple_id = $request->token;
                //     break;
                // }

                $user->password = bcrypt('dummypass'); // TO DO: change to hash

                $saveUser = $user->save();

                // Insert into wp_social_users for NextEnd WP Plugin
                // $requestProvider = $request->provider;

                // if ($requestProvider === 'facebook') {
                //   $requestProvider = 'fb';
                // }

                // DB::table('wp_social_users')->insert(
                //   [
                //     'ID' => $user->ID,
                //     'type' => $requestProvider,
                //     'identifier' => $request->token,
                //     'register_date' => now(),
                //     'login_date' => now(),
                //     'link_date' => now()
                //   ]
                // );

                /* deprecated - mailwizz server not running
                $subscriber = MailwizzHelper::addSubscriber($user->ID);

                if (!empty($subscriber)) {
                    $subscriber = json_decode($subscriber, true);

                    if (isset($subscriber['data']['record']['subscriber_uid'])) {
                        $user->subscriber_id = $subscriber['data']['record']['subscriber_uid'];
                        $user->save();
                    }
                } */

                $userSettings = new UserSettings;
                $userSettings->user_id = $user->id;
                $saveUserSettings = $userSettings->save();

                if (isset($saveUser) && isset($saveUserSettings)) {
                    $token = $user->createToken('API SSO Register & Login - ' . $request->device_type)->accessToken;

                    $apiMessage = trans('SSO Register and Sign in successfully.');

                    unset($user->password);

                    return $this->api_response(['user' => $user, 'token' => $token], true, $apiMessage, 200);
                } else {
                    $apiMessage = trans('User SSO registration failed.');

                    return $this->api_response([], false, $apiMessage, 422, 'error');
                }
            }

            // User exists
            $user = $userCount[0];

            // User has a different signin method
            if ($user->signin_method !== $request->provider) {
                $apiMessage = trans('This account exists with a different login method.');

                return $this->api_response([], false, $apiMessage, 422, 'ssoAccountExist');
            }

            // User is deleted
            if ($user->user_status === 0) {
                $apiMessage = 'User is deleted';

                $payload = [
                    'status' => false,
                    'message' => $apiMessage,
                    'data' => [],
                    'type' => 'userDeleted'
                ];

                return response()->json($payload, 403);
            }

            // User social identifier doesn't match
            if ($user->social_id !== $request->token) {
                $apiMessage = trans('Social token doesn\'t match');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }

            // Validate user social id_token
            // https://oauth2.googleapis.com/tokeninfo?id_token=XYZ123

            $token = $user->createToken('API SSO Login - ' . $request->device_type)->accessToken;

            unset($user->password);

            $apiMessage = trans('SSO Sign in successfully.');

            $user->device_token = $request->device_token;
            $user->save();

            $user->medical_condition = Diagnose::where('user_id', $user->id)->get();

            return $this->api_response(['user' => $user, 'token' => $token], true, $apiMessage, 200);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/check-email",
     *     tags={"Auth"},
     *     summary="Check if email exists",
     *     description="Check if email exists in database",
     *     operationId="checkEmail",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Email is available.",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="Email is not available."
     *     ),
     * )
     */
    public function checkEmail(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'email' => 'required|email',
        ]);

        // 1. Validate Request
        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors()->first(), 422, 'error');
        } else {
            $userCount = User::where([['email', '=', $request->email]])->get();

            // 2. Get Regex Password rules
            $configuration = AppConfiguration::select('value')->where('key', 'password_rules')->first();

            // 3. If email NOT in DB THEN return 'email' + 'regex'
            if (empty($userCount) || count($userCount) === 0) {
                $data = ['email' => $request->email];
                $apiMessage = trans('Email is available.');

                if ($configuration) {
                    $data['password_rules'] = json_decode($configuration['value'], true);
                }
                return $this->api_response($data, true, $apiMessage, 200);
            }

            $user = $userCount[0];
            // 4. If signin_method NOT basic THEN return error
            if ($user->signin_method !== 'basic') {
                $apiMessage = trans('This account exists with a different login method.');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }

            $apiMessage = trans('Email is not available.');

            return $this->api_response([], false, $apiMessage, 200);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/logout",
     *     tags={"Auth"},
     *     summary="Logout an existing account",
     *     description="Logout an existing account",
     *     operationId="logout",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="User have successfully logged out",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="User already logged out"
     *     ),
     * )
     */
    public function logout()
    {
        if (Auth::check()) { // auth('api')->check()
            Auth::user()->token()->revoke();

            $apiMessage = trans('User have successfully logged out');

            return $this->api_response([], true, $apiMessage, 200);
        }

        $apiMessage = trans('User already logged out');

        return $this->api_response([], true, $apiMessage, 200);
    }

    /**
     * @OA\Post(
     *     path="/api/forget-password",
     *     tags={"Auth"},
     *     summary="Forget password",
     *     description="Forget password",
     *     operationId="forgetPassword",
     *         security={{"token": {}}},
     *     @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"email"},
     *           @OA\Property(
     *             property="email",
     *             description="Email",
     *             type="email",
     *           )
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Reset password link sent successfully on your email address",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="Email does not exist"
     *     ),
     * )
     */
    public function forgetPassword(Request $request)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                'email' => 'required|email'
            ]);
            $email = $request->input('email');

            if ($validator->fails()) {
                return $this->api_response([], false, $validator->errors()->first(), 422, 'entityMissing');
            } else {

                $userCount = User::where([['user_status', 1], ['email', $email]])->get();

                if (empty($userCount) || count($userCount) === 0) {
                    $apimessage = trans('Email does not exist.');

                    return $this->api_response([], false, $apimessage, 422, 'accountNotRegistered');
                }

                $user = $userCount[0];

                if ($user->signin_method !== 'basic') {
                    $apimessage = trans('Access denied.');

                    return $this->api_response([], false, $apimessage, 422, 'forgetPasswordAccessDenied');
                }

                $reset_token = base64_encode(Str::random(40));

                User::where('email', $request->input('email'))->update([
                    'hash_generate' => $reset_token,
                    'reset_hash_expiry' => date("Y-m-d H:i:s", strtotime('+60 minutes'))
                ]);

                // construct user name
                $userName = 'customer';

                if ($user->first_name) {
                    $userName = $user->first_name;
                }

                if ($user->last_name) {
                    $userName = $user->last_name;
                }

                if ($user->first_name && $user->last_name) {
                    $userName = $user->first_name . ' ' . $user->last_name;
                }

                // Send email with reset password link
               // $shortLink = ResponseHelper::generateForgetPasswordDeepLink($reset_token);
               // Mail::to(trim($email))->send(new ForgotPassword($shortLink, $userName));
                      // Generate deep link using your ResponseHelper
        $deepLink = ResponseHelper::generateForgetPasswordDeepLink($reset_token);

        // Send email with deep link (similar to verification email)
        Mail::raw("
Hello!

You requested to reset your password for " . env('APP_NAME', 'PURI') . ".

Please reset your password by clicking one of the links below:

Web Browser: {$deepLink['deeplink_url']}

This link will expire in 24 hours.

If you didn't request this, please ignore this email.

Best regards,
" . env('APP_NAME', 'PURI') . " Team
        ", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Reset Your Password - ' . env('APP_NAME', 'PURI'));
        });
                $apiMessage = trans('Reset password link sent successfully on your email address.');

                return $this->api_response([], true, $apiMessage, 200);
            }
        } catch (\Throwable $e) {
            return $this->api_response([], false, 'Internal error occurred. Please contact administrator.', 500);
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reset_token' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors(), 422, 'entityMissing');
        }

        $User = User::where('hash_generate', $request->input('reset_token'))->first();

        if (!empty($User) and $User->reset_hash_expiry->isFuture()) {
            $Password = bcrypt($request->input('password'));
            User::where('hash_generate', $request->input('reset_token'))->update(['password' => "$Password", 'hash_generate' => '']);

            return response()->json(ResponseHelper::response(true, "Password was successfully updated. Please return to PURI App."));
        } else {
            return response()->json(ResponseHelper::response(false, "Invalid or expired reset password token"), 403);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/change-password",
     *     tags={"Auth"},
     *     summary="Change user password",
     *     description="Change user password",
     *     operationId="changePassword",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *           required={"old_password", "new_password"},
     *           @OA\Property(
     *             property="old_password",
     *             description="Old password",
     *             type="old_password",
     *           ),
     *           @OA\Property(
     *             property="new_password",
     *             description="New password",
     *             type="new_password",
     *           )
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="Favourite product set as favourite / not favourite",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors(), 422, 'entityMissing');
        }

        $currentUser = auth('api')->user();

        if ($currentUser) {
            $currentUserEmail = $currentUser->email;

            $user = User::where([['email', '=', $currentUserEmail]])->first();

            if (empty($user)) {
                $apiMessage = trans('Email does not exist in our database.');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }

            if ($user->password === bcrypt($request->old_password)) {
                $user->password = bcrypt($request->new_password);
                $user->save();

                $apiMessage = trans('Password has been changed.');
                unset($user->password);

                return $this->api_response(['user' => $user], true, $apiMessage, 200);
            } else {
                $apiMessage = trans('Wrong old password provided.');

                return $this->api_response([], false, $apiMessage, 422, 'error');
            }
        } else {
            $apiMessage = trans('Please use a valid auth token.');

            return $this->api_response([], false, $apiMessage, 422, 'error');
        }
    }

    public function appResetPassword()
    {
        $token = $_GET['token'];
        $configration = AppConfiguration::select('value')->where('key', 'password_rules')->first();
        $data['rules'] = json_encode(json_decode($configration['value']));

        if (!empty($token)) {
            $user = User::where('hash_generate', $token)->first();

            if (!empty($user) and $user->reset_hash_expiry->isFuture()) {
                $data['token'] = $token;

                return view('admin.app_password_reset', $data);
            }
        }

        return view('admin.app_password_reset', $data);
    }

    public function appStorePassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $token = $data['token'];

            if (!empty($token)) {
                $user = User::where('hash_generate', $token)->first();

                if (!empty($user) && $user->reset_hash_expiry->isFuture()) {
                    $data['token'] = $token;
                    $user->password = bcrypt($data['password']);
                    $user->hash_generate = '';
                    $user->save();

                    return redirect("login");
                } else {
                    return response()->json(ResponseHelper::response(false, "Invalid or expired reset password token"), 403);
                }
            }
        }
    }
}

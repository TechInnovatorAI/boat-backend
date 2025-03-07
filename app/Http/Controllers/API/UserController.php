<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserSettings;
use App\Models\ConsentText;
use App\Models\ConsentUser;
use App\Models\Diagnose;
use App\Models\Country;
use App\Models\Image;
use App\Models\Language;
use App\Models\Result;
use App\Helpers\MailwizzHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Mail;
use Illuminate\Support\Facades\DB;

// use Illuminate\Support\Facades\Mail;

class UserController extends BaseController
{
    function getUserTermsPrivacyMarketing($userId)
    {
        $userAccept = (object)null;
        $userAccept->accept_terms = 0;
        $userAccept->accept_privacy = 0;
        $userAccept->accept_marketing = 0;

        $consentsReleasedIds = ConsentText::where('is_released', 1)->pluck('id');
        $consentUserIds = ConsentUser::where('user_id', $userId)->get()->toArray();

        foreach ($consentUserIds as $item) {
            if ($consentsReleasedIds->contains($item['consent_text_id'])) {
                $currentConsentType = ConsentText::where('id', $item['consent_text_id'])->get('type')->first();

                if ($currentConsentType->type === 'terms') {
                    $userAccept->accept_terms = 1;
                }

                if ($currentConsentType->type === 'privacy') {
                    $userAccept->accept_privacy = 1;
                }

                if ($currentConsentType->type === 'marketing') {
                    $userAccept->accept_marketing = 1;
                }
            }
        }

        return $userAccept;
    }

    /**
     * @OA\Get(
     *     path="/api/users",
     *     tags={"User"},
     *     summary="Get all users",
     *     description="Get all users",
     *     operationId="getUsers",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Users data",
     *     )
     * )
     */
    public function getUsers()
    {
        $users = User::get()->toArray();

        $apiMessage = trans('Users data');

        return parent::api_response($users, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/users/{id}",
     *     tags={"User"},
     *     summary="Get user by id",
     *     description="Get user by id",
     *     operationId="getUserById",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a user",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="User data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getUserById($id)
    {
        $userById = User::where('id', $id)->get()->toArray();

        if (empty($userById)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('User data');

        return parent::api_response($userById, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/user-settings-list",
     *     tags={"User"},
     *     summary="Get all user settings list",
     *     description="Get all user settings list",
     *     operationId="getUserSettingsList",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="Users Settings data",
     *     )
     * )
     */
    public function getUserSettingsList()
    {
        $userSettings = UserSettings::get()->toArray();

        $apiMessage = trans('Users Settings data');

        return parent::api_response($userSettings, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/user-settings-list/{id}",
     *     tags={"User"},
     *     summary="Get user settings by id",
     *     description="Get user settings by id",
     *     operationId="getUserSettingsById",
     *         security={{"token": {}}},
     * 		 @OA\Parameter(
     *       parameter="id",
     *         name="id",
     *         description="The ID specific to a user settings",
     *   		 @OA\Schema(
     *             type="integer"
     *         ),
     *         in="path",
     *         required=false
     *         ),
     *     @OA\Response(
     *       response=200,
     *       description="User Settings data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getUserSettingsById($id)
    {
        $userSettingsById = UserSettings::where('id', $id)->get()->toArray();

        if (empty($userSettingsById)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('User Settings data');

        return parent::api_response($userSettingsById, true, $apiMessage);
    }

    /**
     * @OA\Get(
     *     path="/api/user-settings",
     *     tags={"User"},
     *     summary="Get user settings for current user",
     *     description="Get user settings for current user",
     *     operationId="getUserSettings",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="User settings data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getUserSettings()
    {
        $currentUserId = auth('api')->user()->ID;

        $userSettingsData = UserSettings::where('user_id', $currentUserId)->get()->first();

        if (empty($userSettingsData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('User settings data');

        return parent::api_response($userSettingsData, true, $apiMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/user-settings",
     *     tags={"User"},
     *     summary="Update user settings",
     *     description="Update user settings",
     *     operationId="updateUserSettings",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *           @OA\Property(
     *             property="test_timer",
     *             description="Test timer",
     *             type="test_timer",
     *           ),
     *           @OA\Property(
     *             property="unit",
     *             description="Default unit",
     *             type="unit",
     *           ),
     *           @OA\Property(
     *             property="theme",
     *             description="Favourite theme",
     *             type="theme",
     *           )
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="User settings updated",
     *     ),
     *     @OA\Response(
     *       response=400,
     *       description="No data found"
     *     ),
     * )
     */
    public function updateUserSettings(Request $request)
    {
        $currentUserId = auth('api')->user()->ID;

        $userSettingsData = UserSettings::where('user_id', $currentUserId)->get()->first();

        if (empty($userSettingsData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        if ($request->has('test_timer')) {
            $userSettingsData->test_timer = $request->test_timer;
        }

        if ($request->has('unit')) {
            $userSettingsData->unit = $request->unit;
        }


        if ($request->has('theme')) {
            $userSettingsData->theme = $request->theme;
        }

        $userSettingsDataSave = $userSettingsData->save();

        if (isset($userSettingsDataSave)) {
            $apiMessage = trans('User settings updated');

            return parent::api_response($userSettingsData, true, $apiMessage);
        } else {
            $apiMessage = trans('Something went wrong.');

            return parent::api_response([], false, $apiMessage);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/user-profile",
     *     tags={"User"},
     *     summary="Get user profile for current user",
     *     description="Get user profile for current user",
     *     operationId="getUserProfile",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="User profile data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found",
     *     )
     * )
     */
    public function getUserProfile()
    {
        $currentUserId = auth('api')->user()->ID;

        $userData = User::find($currentUserId);

        if (empty($userData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $userAccept = $this->getUserTermsPrivacyMarketing($currentUserId);

        $userData->accept_terms = $userAccept->accept_terms;
        $userData->accept_privacy = $userAccept->accept_privacy;
        $userData->accept_marketing = $userAccept->accept_marketing;

        $userData->medical_condition = Diagnose::where('user_id', $currentUserId)->get();
        $userData->country_data = Country::find($userData->country);
        $userData->profile_img_data = Image::find($userData->profile_img);
        $userData->favourite_language_data = Language::find($userData->favourite_language);

        $userData->tests_count = Result::where('user_id', $currentUserId)->count();

        $apiMessage = trans('User data');

        return parent::api_response($userData, true, $apiMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/user-profile",
     *     tags={"User"},
     *     summary="Update user profile",
     *     description="Update user profile",
     *     operationId="updateUserProfile",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *           @OA\Property(
     *             property="title",
     *             description="Title",
     *             type="title",
     *           ),
     *           @OA\Property(
     *             property="first_name",
     *             description="First name",
     *             type="first_name",
     *           ),
     *           @OA\Property(
     *             property="last_name",
     *             description="Last name",
     *             type="last_name",
     *           ),
     *           @OA\Property(
     *             property="dob",
     *             description="Date of birth",
     *             type="dob",
     *           ),
     *           @OA\Property(
     *             property="gender",
     *             description="Gender",
     *             type="gender",
     *           ),
     *           @OA\Property(
     *             property="phone",
     *             description="Phone",
     *             type="phone",
     *           ),
     *           @OA\Property(
     *             property="country",
     *             description="Country",
     *             type="country",
     *           ),
     *           @OA\Property(
     *             property="profile_img",
     *             description="Profile image",
     *             type="profile_img",
     *           ),
     *           @OA\Property(
     *             property="medical_condition",
     *             description="Medical condition",
     *             type="medical_condition",
     *           ),
     *           @OA\Property(
     *             property="language",
     *             description="Language",
     *             type="language",
     *           ),
     *           @OA\Property(
     *             property="accept_terms",
     *             description="Accept terms and conditions",
     *             type="accept_terms",
     *           ),
     *           @OA\Property(
     *             property="accept_privacy",
     *             description="Accept privacy",
     *             type="accept_privacy",
     *           ),
     *           @OA\Property(
     *             property="accept_marketing",
     *             description="Accept marketing",
     *             type="accept_marketing",
     *           ),
     *         )
     *       )
     *     ),
     *     @OA\Response(
     *       response=200,
     *       description="User updated",
     *     ),
     *     @OA\Response(
     *       response=400,
     *       description="No data found"
     *     ),
     * )
     */
    public function updateUserProfile(Request $request)
    {
        $currentUserId = auth('api')->user()->ID;

        $userData = User::find($currentUserId);

        if (empty($userData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        if ($request->has('email')) {
            $userData->email = $request->email;
        }

        if ($request->has('title')) {
            $userData->title = $request->title;
        }

        if ($request->has('first_name')) {
            $userData->first_name = $request->first_name;
            $userData->user_nicename = $request->first_name;
            $userData->display_name = $request->first_name;
        }

        if ($request->has('last_name')) {
            $userData->last_name = $request->last_name;
        }

        if ($userData->email && empty($userData->user_login)) {
            $explode = explode("@", $userData->email);
            if (isset($explode[0])) {
                $userData->user_login = $explode[0];
            }
        }

        if ($request->has('dob')) {
            $userData->dob = $request->dob;
        }

        if ($request->has('gender')) {
            $userData->gender = $request->gender;
        }

        if ($request->has('phone')) {
            $userData->phone = $request->phone;
        }

        if ($request->has('country')) {
            $userData->country = $request->country;
        }

        if ($request->has('profile_img')) {
            $userData->profile_img = $request->profile_img;
        }

        if ($request->has('medical_condition')) {
            Diagnose::where('user_id', $currentUserId)->delete();

            if ($request->medical_condition) {
                $array = explode(",", $request->medical_condition);

                foreach ($array as $medicalItem) {
                    if (is_numeric($medicalItem)) {
                        $numericDiagnose = new Diagnose();
                        $numericDiagnose->user_id = $currentUserId;
                        $numericDiagnose->diagnosis = $medicalItem;
                        $numericDiagnose->source = 'api';
                        $numericDiagnose->save();
                    } else if (is_string($medicalItem)) {
                        $stringDiagnose = new Diagnose();
                        $stringDiagnose->user_id = $currentUserId;
                        $stringDiagnose->diagnosis = $medicalItem;
                        $stringDiagnose->source = 'manual';
                        $stringDiagnose->save();
                    }
                }
            }
        }

        $userLanguage = $userData->favourite_language;

        if ($request->has('language')) {
            $userLanguage = $request->language;
            $userData->favourite_language = $userLanguage;
        }

        $userDataSave = $userData->save();

        if ($request->has('accept_terms')) {
            $releasedTerms = ConsentText::where([['is_released', 1], ['type', 'terms']])->get();

            foreach ($releasedTerms as $releasedTermItem) {
                $termsAlreadyAccepted = null;

                if ($releasedTermItem) {
                    $termsAlreadyAccepted = ConsentUser::where('user_id', $currentUserId)
                        ->where('consent_text_id', $releasedTermItem->id)
                        ->get()->first();

                    if (!$termsAlreadyAccepted) {
                        $acceptTerms = new ConsentUser();
                        $acceptTerms->user_id = $currentUserId;
                        $acceptTerms->consent_text_id = $releasedTermItem->id;
                        $acceptTerms->save();
                    }
                }
            }
        }

        if ($request->has('accept_privacy')) {
            $releasedPrivacy = ConsentText::where([['is_released', 1], ['type', 'privacy']])->get();

            foreach ($releasedPrivacy as $releasedPrivacyItem) {
                $privacyAlreadyAccepted = null;

                if ($releasedPrivacyItem) {
                    $privacyAlreadyAccepted = ConsentUser::where('user_id', $currentUserId)
                        ->where('consent_text_id', $releasedPrivacyItem->id)
                        ->get()->first();

                    if (!$privacyAlreadyAccepted) {
                        $acceptPrivacy = new ConsentUser();
                        $acceptPrivacy->user_id = $currentUserId;
                        $acceptPrivacy->consent_text_id = $releasedPrivacyItem->id;
                        $acceptPrivacy->save();
                    }
                }
            }
        }

        if ($request->has('accept_marketing')) {
            $releasedMarketing = ConsentText::where([['is_released', 1], ['type', 'marketing']])->get();

            foreach ($releasedMarketing as $releasedMarketItem) {
                $marketingAlreadyAccepted = null;

                if ($releasedMarketItem) {
                    $marketingAlreadyAccepted = ConsentUser::where('user_id', $currentUserId)
                        ->where('consent_text_id', $releasedMarketItem->id)
                        ->get()->first();

                    if (!$marketingAlreadyAccepted) {
                        $acceptMarketing = new ConsentUser();
                        $acceptMarketing->user_id = $currentUserId;
                        $acceptMarketing->consent_text_id = $releasedMarketItem->id;
                        $acceptMarketing->save();
                    }
                }
            }
        }

        if ($request->has('accept_marketing') && $request->accept_marketing == 0) {
            $consentList = ConsentUser::join('consent_text', 'consent_user.consent_text_id', '=', 'consent_text.id')
                ->where('consent_user.user_id', $currentUserId)
                ->where('consent_text.type', 'marketing')
                ->get(['consent_user.id'])->first();

            if ($consentList) {
                ConsentUser::where('id', $consentList['id'])->delete();
            }
        }

        $userAccept = $this->getUserTermsPrivacyMarketing($currentUserId);

        $userData->accept_terms = $userAccept->accept_terms;
        $userData->accept_privacy = $userAccept->accept_privacy;
        $userData->accept_marketing = $userAccept->accept_marketing;

        $userData->medical_condition = Diagnose::where('user_id', $currentUserId)->get();
        $userData->country_data = Country::find($userData->country);
        $userData->profile_img_data = Image::find($userData->profile_img);
        $userData->favourite_language_data = Language::find($userData->favourite_language);

        if (isset($userDataSave)) {
            $apiMessage = trans('User updated');

            return parent::api_response($userData, true, $apiMessage);
        } else {
            $apiMessage = trans('Something went wrong.');

            return parent::api_response([], false, $apiMessage);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/user-profile",
     *     tags={"User"},
     *     summary="Delete user profile",
     *     description="Delete user profile",
     *     operationId="deleteUserProfile",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="User deleted",
     *     ),
     *     @OA\Response(
     *       response=400,
     *       description="No data found"
     *     ),
     * )
     */
    public function deleteUserProfile()
    {
        $currentUserId = auth('api')->user()->ID;

        $userData = User::find($currentUserId);

        if (empty($userData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $userData->user_status = 0;
        $userData->first_name = '';
        $userData->last_name = '';
        $userData->user_login = '';
        $userData->user_nicename = '';
        $userData->display_name = '';

        $currentDate = date('Y-m-d H:i:s');
        $userData->email = substr(encrypt($currentUserId . $currentDate), 0, 255);
        $userData->social_temp_email = '';
        $userData->social_id = '';

        $userDataSave = $userData->save();

        // Delete from wp_social_users for NextEnd WP Plugin
        // DB::table('wp_social_users')->where('ID', $currentUserId)->delete();

        MailwizzHelper::deleteSubscriber($userData->ID);
        auth('api')->user()->token()->revoke();

        if ($userDataSave) {
            $apiMessage = trans('User deleted');

            return parent::api_response($userData, true, $apiMessage);
        } else {
            $apiMessage = trans('Something went wrong.');

            return parent::api_response([], false, $apiMessage);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/download-data",
     *     tags={"User"},
     *     summary="Download user data",
     *     description="Download user data from database",
     *     operationId="downloadData",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="User data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found"
     *     ),
     * )
     */
    public function downloadData(Request $request)
    {
        $currentUserId = auth('api')->user()->ID;

        $userData = User::find($currentUserId);

        if (empty($userData)) {
            $apiMessage = trans('No data found');

            return parent::api_response([], false, $apiMessage);
        }

        $apiMessage = trans('User data');

        // return $request->type;
        return parent::api_response($userData, true, $apiMessage);
    }

    /**
     * @OA\Post(
     *     path="/api/contact-us",
     *     tags={"User"},
     *     summary="Contact us action",
     *     description="Contact us action",
     *     operationId="contactUs",
     *         security={{"token": {}}},
     * 	   @OA\RequestBody(
     *       description="Input data format",
     *       @OA\MediaType(
     *         mediaType="application/x-www-form-urlencoded",
     *         @OA\Schema(
     *           type="object",
     *                     required={"content"},
     *           @OA\Property(
     *             property="content",
     *             description="Content",
     *             type="string",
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
     *       description="User data",
     *     ),
     *     @OA\Response(
     *       response=422,
     *       description="No data found"
     *     ),
     * )
     */
    public function contactUs(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'content' => 'required'
        ]);

        $currentUserId = auth('api')->user()->ID;
        $userData = User::find($currentUserId);
        $userEmail = $userData->email;

        if ($validator->fails()) {
            return $this->api_response([], false, $validator->errors()->first(), 422);
        } else {
            $data['title'] = "Puri App - Contact Us";
            $data['content'] = $request->content;

            $mail = Mail::send('admin.mail_contact_us', $data, function ($message) use ($userEmail) {
                $message->to($userEmail, 'Receiver Name')->subject('Health App');
            });

            if (isset($mail)) {
                $apimessage = trans('Message sent');

                return $this->api_response([], true, $apimessage, 200);
            } else {
                $apimessage = trans('Something went wrong.');

                return $this->api_response([], false, $apimessage, 200);
            }
        }
    }
}

<?php

use App\Http\Controllers\API\AppController;
use App\Http\Controllers\API\AppVersionController;
use App\Http\Controllers\API\AssayController;
use App\Http\Controllers\API\BrandController;
use App\Http\Controllers\API\CompanyController;
use App\Http\Controllers\API\ConsentController;
use App\Http\Controllers\API\ConsentNoAuthController;
use App\Http\Controllers\API\CountryController;
use App\Http\Controllers\API\DiagnoseController;
use App\Http\Controllers\API\GoogleInAppController;
use App\Http\Controllers\API\ImageController;
use App\Http\Controllers\API\JiraController;
use App\Http\Controllers\API\LanguageController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ProductNoAuthController;
use App\Http\Controllers\API\PubSubController;
use App\Http\Controllers\API\ReportsController;
use App\Http\Controllers\API\RequirementsController;
use App\Http\Controllers\API\ResultController;
use App\Http\Controllers\API\StripeController;
use App\Http\Controllers\API\ThemeController;
use App\Http\Controllers\API\UnitController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\Yacht\Api\YachtController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::get('/welcome', ['as' => 'welcome', 'uses' => 'App\Http\Controllers\ASDController@viewWelcome']);
// Route::get('/user_not_logged', ['as' => 'user_not_logged', 'uses' => 'App\Http\Controllers\ASDController@userNotLogged']);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
// 	return $request->user();
// });

#region Auth Controller
Route::post('/check-email', [AuthController::class, 'checkEmail']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/email-verify', [AuthController::class, 'emailVerify']);
Route::post('/resend-email-verification', [AuthController::class, 'resendEmailVerification']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/login-sso', [AuthController::class, 'loginSSO']);

Route::post('/forget-password', [AuthController::class, 'forgetPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
#endregion

#region App Configuration
Route::get('/app-configuration', [AppController::class, 'getAppConfig']);
#endregion

#region App Version
Route::get('/app-versions', [AppVersionController::class, 'getAppVersions']);
Route::get('/app-versions/{id}', [AppVersionController::class, 'getAppVersionById']);
#endregion

#region Auth SSO
Route::get('/auth/{provider}/', [SocialiteController::class, 'redirectToSocialite']);
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handleSocialiteCallback']);
Route::post('/auth-apple', [SocialiteController::class, 'handleApple']);
Route::post('/auth-apple/callback', [SocialiteController::class, 'callbackApple']);
#endregion

#region NoAuth
#region Product - No Auth
Route::get('/products', [ProductNoAuthController::class, 'getProducts']);
Route::post('/products', [ProductNoAuthController::class, 'getProductByName']);
Route::get('/products/{id}', [ProductNoAuthController::class, 'getProductById']);
Route::get('/chart/{productId}', [ProductNoAuthController::class, 'getChart']);
#endregion

#region Consent - NoAuth
Route::get('/consent-texts', [ConsentNoAuthController::class, 'getConsentTexts']);
Route::get('/consent-texts/{id}', [ConsentNoAuthController::class, 'getConsentTextById']);
#endregion

#region Country - NoAuth
Route::get('/countries', [CountryController::class, 'getCountries']);
Route::get('/countries/{id}', [CountryController::class, 'getCountryById']);
#endregion

#region Yacht Requirements
Route::get('/yacht-requirements', [RequirementsController::class, 'yachtRequirements']);
#endregion

#endregion

#region Protected
Route::group(['middleware' => ['api', 'auth:api']], function () {

    #region AuthController
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/check-email-verify', [AuthController::class, 'checkEmailVerify']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    #endregion

    #region Assay Controller
    Route::get('/master-assays', [AssayController::class, 'getMasterAssays']);
    Route::get('/master-assays/{id}', [AssayController::class, 'getMasterAssayById']);
    Route::get('/assay-templates', [AssayController::class, 'getAssayTemplates']);
    Route::get('/assay-templates/{id}', [AssayController::class, 'getAssayTemplateById']);
    Route::get('/assay-item-templates', [AssayController::class, 'getAssayItemTemplates']);
    Route::get('/assay-item-templates/{id}', [AssayController::class, 'getAssayItemTemplateById']);
    #endregion

    #region Brand Controller
    Route::get('/brands', [BrandController::class, 'getBrands']);
    Route::get('/brands/{id}', [BrandController::class, 'getBrandById']);
    #endregion

    #region Company Controller
    Route::get('/companies', [CompanyController::class, 'getCompanies']);
    Route::get('/companies/{id}', [CompanyController::class, 'getCompanyById']);
    #endregion

    #region Consent Controller
    Route::get('/consent-users', [ConsentController::class, 'getConsentUsers']);
    Route::get('/consent-users/{id}', [ConsentController::class, 'getConsentUserById']);
    #endregion

    #region Diagnose Controller
    Route::get('/diagnoses', [DiagnoseController::class, 'getDiagnoses']);
    Route::get('/diagnoses/{id}', [DiagnoseController::class, 'getDiagnoseById']);
    Route::get('/diagnoses-illness', [DiagnoseController::class, 'getDiagnosesIllness']);
    Route::get('/diagnoses-illness/{id}', [DiagnoseController::class, 'getDiagnosesIllnessById']);
    #endregion

    #region Image Controller
    Route::get('/images', [ImageController::class, 'getImages']);
    Route::get('/images/{id}', [ImageController::class, 'getImageById']);
    Route::post('image', [ImageController::class, 'imageStore']);
    #endregion

    #region Language Controller
    Route::get('/language-texts', [LanguageController::class, 'getLanguageTexts']);
    Route::get('/language-texts/{id}', [LanguageController::class, 'getLanguageTextById']);
    #endregion

    #region Product Controller
    Route::post('/products/favourite/{productId}', [ProductController::class, 'setFavouriteProduct']);

    Route::get('/products-auth', [ProductController::class, 'getProducts']);
    Route::post('/products-auth', [ProductController::class, 'getProductByName']);

    Route::get('/product-categories', [ProductController::class, 'getProductCategories']);
    Route::get('/product-categories/{id}', [ProductController::class, 'getProductCategoryById']);
    #endregion

    #region PubSub Controller
    Route::post('/verify-purchase', [PubSubController::class, 'verifyPurchase']);
    Route::post('/cancel-subscription', [PubSubController::class, 'cancelSubscription']);
    Route::get('/subscriptions', [PubSubController::class, 'getSubscriptions']);
    #endregion

    #region GoogleInApp Controller
    Route::any('/pubsub', [GoogleInAppController::class, 'listenAndroid'])->name('pubsub');
    Route::any('/pubsub-ios', [GoogleInAppController::class, 'listenApple'])->name('pubsub-ios');
    #endregion

    #region Stripe Controller
    Route::any('/listen-stripe', [StripeController::class, 'listen'])->name('listenStripe');
    #endregion

    #region Result Controller
    Route::post('/reports', [ReportsController::class, 'reportsByAssay']);

    Route::get('/results', [ResultController::class, 'getResults']);
    Route::post('/results', [ResultController::class, 'createResult']);
    Route::get('/results/{id}', [ResultController::class, 'getResultById']);
    Route::post('/resultsByAssay', [ResultController::class, 'getResultsByAssay']);
    #endregion

    #region Theme Controller
    Route::get('/themes', [ThemeController::class, 'getThemes']);
    Route::get('/themes/{id}', [ThemeController::class, 'getThemeById']);
    #endregion

    #region Unit Controller
    Route::get('/units', [UnitController::class, 'getUnits']);
    Route::get('/units/{id}', [UnitController::class, 'getUnitById']);
    #endregion

    #region User Controller
    Route::get('/users', [UserController::class, 'getUsers']);
    Route::get('/users/{id}', [UserController::class, 'getUserById']);

    Route::get('/user-settings-list', [UserController::class, 'getUserSettingsList']);
    Route::get('/user-settings-list/{id}', [UserController::class, 'getUserSettingsById']);

    Route::get('/user-settings', [UserController::class, 'getUserSettings']);
    Route::post('/user-settings', [UserController::class, 'updateUserSettings']);

    Route::get('/user-profile', [UserController::class, 'getUserProfile']);
    Route::post('/user-profile', [UserController::class, 'updateUserProfile']);
    Route::delete('/user-profile', [UserController::class, 'deleteUserProfile']);

    Route::post('/download-data', [UserController::class, 'downloadData']);
    Route::post('/contact-us', [UserController::class, 'contactUs']);
    #endregion

    #region Yacht Controller
    Route::get('/yacht-create', [YachtController::class, 'create']);
    Route::post('/yacht-create', [YachtController::class, 'store']);
    #endregion
});

# region Yacht measure lookup
Route::prefix('yacht/api')->group(function () {
    Route::get('kinds/{kind}/measures', [\App\Http\Controllers\Yacht\Api\MeasureLookupController::class, 'measuresByKind']);
    Route::get('measures/{measure}/uoms', [\App\Http\Controllers\Yacht\Api\MeasureLookupController::class, 'uomsForMeasure']);
});
#endregion

#endregion

#region unprotected

#endregion

#region Language Controller
Route::get('/languages', [LanguageController::class, 'getLanguages']);
Route::get('/languages/{id}', [LanguageController::class, 'getLanguageById']);

Route::get('/notLoggedIn', ['as' => 'notLoggedIn', 'uses' => 'App\Http\Controllers\AuthController@notLoggedIn']);
#endregion

#region Jira Controller
Route::post('/jira/create-issue', [JiraController::class, 'createIssue']);
Route::post('/jira/create-issue-unauth-user', [JiraController::class, 'createIssueUnauthorised']);
Route::post('/jira/issues/{pageId}', [JiraController::class, 'getIssues']);
Route::get('/jira/issue/{key}', [JiraController::class, 'getIssue']);
#endregion
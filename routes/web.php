<?php

use App\Http\Controllers\ActionLogController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AppVersionController;
use App\Http\Controllers\AssayTemplateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ClauseController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\ConsentNoAuthController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\DiagnosesIllnessController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LanguageTextController;
use App\Http\Controllers\MasterAssayController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductAffiliateController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\Requirements\RegulationController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ResultMasterAssayController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubregionController;
use App\Http\Controllers\SubscriptionsHistoryController;
use App\Http\Controllers\SwitchTeamController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UnitConversionController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSubscriptionsController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
});
Route::controller(ConsentNoAuthController::class)->group(function () {
    Route::get('/terms', 'index')->name('public.terms');
});
// Test Admin Middleware
Route::get('/1', function () {
    return view('teamAdmin.index');
});
Route::middleware(['guest'])->controller(LoginController::class)->prefix('user')->group(function () {
    Route::get('signin', 'showUserSignin')->name('authUser.signin');
    Route::post('signin', 'Login')->name('authUser.login');
});

Route::redirect('/signin', '/dashboard');
Route::get('/login/forgotPassword', function () {
    return view('/auth/forgotPassword');
});
#region Roles
Route::resource('roles', RoleController::class);
Route::get('teams/{id}/role/create/', [RoleController::class, 'create'])->name('teams.roles.create');
Route::post('teams/{id}/role/create/', [RoleController::class, 'store'])->name('teams.roles.store');
Route::get('roles/{roleId}/delete', [RoleController::class, 'destroy']);
Route::get('roles/{rolesId}', [RoleController::class, 'show']);
Route::get('roles/{roleId}/give-permissions', [RoleController::class, 'addPermissionToRole']);
Route::put('roles/{roleId}/give-permissions', [RoleController::class, 'givePermissionToRole']);
#endregion

#region Permissions
Route::resource('permissions', PermissionController::class);
Route::get('permissions/{permissionId}/delete', [PermissionController::class, 'destroy']);
Route::get('permissions/{permissionId}', [PermissionController::class, 'show']);
#endregion
#region Teams
// Route::resource('teams', TeamController::class);
Route::get('teams/', [TeamController::class, 'index']);
Route::get('teams/{teamId}/delete', [TeamController::class, 'destroy']);
Route::get('teams/{teamId}', [TeamController::class, 'show']);
Route::get('teams/{teamId}/add-roles', [RoleController::class, 'create']);
#endregion

#region Users
// Create
Route::group(['middleware' => ['can:Create user']], function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

// Users - Show
Route::middleware(['can:View users '])->group(function () {
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
// User - Edit
Route::group(['middleware' => ['can:Edit user']], function () {
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});

// Add Roles to User
Route::group(['middleware' => ['can:Assign permissions to role']], function () {
    Route::get('/users/{id}/add-roles', [UserController::class, 'addRoleToUser']);
    Route::put('/users/{id}/add-roles', [UserController::class, 'giveRoleToUser']);
});

// User Delete
Route::group(['middleware' => ['can:Delete user']], function () {
    Route::get('/users/{id}/delete', [UserController::class, 'destroy'])->name('users.destroy');
});
#endregion

// Reset Password
Route::get('/app/reset-password', [AuthController::class, 'appResetPassword']);
Route::post('/app/store-password/', [AuthController::class, 'appStorePassword']);
Route::get('/app/verify', [AuthController::class, 'verify']);

// User Dashboard

Route::controller(UserDashboardController::class)->group(function () {
    Route::get('/user/dashboard', 'index')->name("user.dashboard.index");
});

// Role Switcher
Route::middleware(['auth'])->group(function () {
    Route::get('/switch-team/{team}', SwitchTeamController::class)->name('switch.team');
});

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// App Status Routes
Route::get('/app-status', [AppController::class, 'getAppConfiguration'])->name('AppStatus');
Route::post('/app-status', [AppController::class, 'setAppStatus'])->name('AppStatusSet');
Route::post('/maintenance-mode', [AppController::class, 'setMaintenanceModeDetails'])->name('MaintenanceModeSet');

// App Version Routes
Route::get('/app-version/list', [AppVersionController::class, 'index'])->name('AppVersionList');
Route::post('/app-version/store', [AppVersionController::class, 'store'])->name('AppVersionStore');
Route::any('/app-version/manage/{appVersionId}', [AppVersionController::class, 'manage'])->name('AppVersionManage');

// Action Log
Route::get('/action-log/list', [ActionLogController::class, 'index'])->name('ActionLogList');

// Reports Routes
Route::any('/reports', [ReportsController::class, 'index'])->name('reports');

// DB Routes
Route::any('/database-tables', [DatabaseController::class, 'index'])->name('DatabaseTables');

// Brand Routes
Route::get('/brands/list', [BrandController::class, 'index'])->name('BrandList');
Route::post('/brand/store', [BrandController::class, 'store'])->name('BrandStore');
Route::any('/brand/manage/{brandId}', [BrandController::class, 'manage'])->name('BrandManage');
Route::get('/brand/approve/{brandId}', [BrandController::class, 'approve'])->name('BrandApprove');
Route::get('/brand/unapprove/{brandId}', [BrandController::class, 'unapprove'])->name('BrandUnapprove');

// Company Routes
Route::get('/companies/list', [CompanyController::class, 'index'])->name('CompanyList');
Route::post('/company/store', [CompanyController::class, 'store'])->name('CompanyStore');
Route::any('/company/manage/{companyId}', [CompanyController::class, 'manage'])->name('CompanyManage');
Route::get('/company/approve/{companyId}', [CompanyController::class, 'approve']);
Route::get('/company/unapprove/{companyId}', [CompanyController::class, 'unapprove']);

#region Medical Conditions
Route::get('/diagnoses-illness/list', [DiagnosesIllnessController::class, 'index'])->name('DiagnosesIllnessList');
Route::any('/diagnoses-illness/manage/{diagnosesIllnessId}', [DiagnosesIllnessController::class, 'manage'])->name('DiagnosesIllnessManage');
Route::any('/diagnoses-illness/update/{id}', [DiagnosesIllnessController::class, 'update'])->name('DiagnosesIllnessUpdate');
Route::get('/diagnoses-illness/add', [DiagnosesIllnessController::class, 'store'])->name('DiagnosesIllnessAdd');
Route::post('/diagnoses-illness/store', [DiagnosesIllnessController::class, 'store'])->name('DiagnosesIllnessStore');
##endregion

##region Product Routes
Route::get('/products/list', [ProductController::class, 'index'])->name('ProductList');
Route::get('/product/approve/{id}', [ProductController::class, 'approve']);
Route::get('/product/unapprove/{id}', [ProductController::class, 'unapprove']);
Route::get('/product/activate/{id}', [ProductController::class, 'activate']);
Route::post('/product/storeVersion/{id}', [ProductController::class, 'storeVersion']);
Route::post('/product/store', [ProductController::class, 'store'])->name('ProductStore');
Route::any('/product/manage/{productId}', [ProductController::class, 'manage'])->name('ProductManage');
Route::get('/product/preview/{productId}', [ProductController::class, 'preview'])->name('ProductPreview');
Route::get('/products-progress', [ProductController::class, 'progress'])->name('ProductProgress');
Route::get('/products-version-assay', [ProductController::class, 'productVersionAssayList'])->name('ProductVersionAssay');
Route::post('/product/affiliate/{id}', [ProductController::class, 'affiliate']);
##endregion

// Product Category Routes
Route::get('/product-categories/list', [ProductCategoryController::class, 'index'])->name('ProductCategoryList');
Route::post('/product-category/store', [ProductCategoryController::class, 'store'])->name('ProductCategoryStore');
Route::any('/product-category/manage/{productCategoryId}', [ProductCategoryController::class, 'manage'])->name('ProductCategoryManage');
Route::get('/product-category/approve/{productCategoryId}', [ProductCategoryController::class, 'approve'])->name('ProductCategoryApprove');
Route::get('/product-category/unapprove/{productCategoryId}', [ProductCategoryController::class, 'unapprove'])->name('ProductCategoryUnapprove');

// Regulations
Route::group(['middleware' => 'auth', 'prefix' => 'regulations'], function () {
    // Regulations
    Route::get('/', [RegulationController::class, 'index'])->name('regulations.index');
    Route::get('/create', [RegulationController::class, 'create'])->name('regulations.create');
    Route::get('/{id}', [RegulationController::class, 'show'])->name('regulations.show');
    Route::post('', [RegulationController::class, 'store'])->name('regulation.store');
    // Clauses
    Route::post('/{id}', [ClauseController::class, 'store'])->name('clause.store');
    Route::get('/{id}/clause/create', [ClauseController::class, 'create'])->name('clauses.create');
    Route::get('/clauses/{id}', [ClauseController::class, 'show'])->name('clauses.show');

    // Regulation Sections
//    Route::get('/{id}/section/create', [RegulationStructureController::class, 'create'])->name('clauses.create');
});

// Route::resource('regulations', RegulationController::class);


// Document Routes
Route::get('/documents/list/{productId}', [DocumentController::class, 'index'])->name('DocumentList');
Route::any('/document/store/{productId}', [DocumentController::class, 'store'])->name('DocumentStore');
Route::get('/document/delete/{documentId}/{productId}', [DocumentController::class, 'delete'])->name('DocumentDelete');
Route::get('/document/download/{documentId}', [DocumentController::class, 'download'])->name('DocumentDownload');

// AssayTemplate Routes
Route::get('/assay-templates/list/{productId}', [AssayTemplateController::class, 'index'])->name('AssayTemplateList');
Route::any('/assay-template/store/{productId}', [AssayTemplateController::class, 'store'])->name('AssayTemplateStore');
Route::any('/assay-template/column/store/{templateId}', [AssayTemplateController::class, 'columnStore'])->name('AssayTemplateColumnStore');
Route::any('/assay-template/row-reorder/{productId}', [AssayTemplateController::class, 'rowReorder'])->name('AssayTemplateRowReorder');
Route::post('/assay-template/check', [AssayTemplateController::class, 'check'])->name('AssayTemplateCheck');
Route::get('/assay-template/delete/{templateId}', [AssayTemplateController::class, 'delete'])->name('AssayTemplateDelete');

Route::any('/assay-template/manage/{templateId}', [AssayTemplateController::class, 'manage'])->name('AssayTemplateManage');
Route::get('/assay-template/column/delete/{templateId}', [AssayTemplateController::class, 'columnDelete'])->name('AssayTemplateColumnDelete');

// Unit Routes
Route::get('/units/list', [UnitController::class, 'index'])->name('UnitList');
Route::post('/unit/store', [UnitController::class, 'store'])->name('UnitStore');
Route::any('/unit/manage/{unitId}', [UnitController::class, 'manage'])->name('UnitManage');
Route::get('/unit/approve/{unitId}', [UnitController::class, 'approve'])->name('UnitApprove');
Route::get('/unit/unapprove/{unitId}', [UnitController::class, 'unapprove'])->name('UnitUnapprove');

// Unit conversions
Route::get('/unit-conversions/list', [UnitConversionController::class, 'index'])->name('UnitConversionList');
Route::get('/unit-conversions/list/{unitId}', [UnitConversionController::class, 'getUnitConversionFrom'])->name('UnitConversionFrom');
Route::post('/unit-conversions/store', [UnitConversionController::class, 'store'])->name('UnitConversionStore');
Route::any('/unit-conversions/manage/{unitId}', [UnitConversionController::class, 'manage'])->name('UnitConversionManage');
Route::get('/unit-conversions/approve/{unitId}', [UnitConversionController::class, 'approve'])->name('UnitConversionApprove');
Route::get('/unit-conversions/unapprove/{unitId}', [UnitConversionController::class, 'unapprove'])->name('UnitConversionUnapprove');

// Consents
Route::get('/consent/list', [ConsentController::class, 'getConsentList'])->name('ConsentList');
Route::any('/consent/store', [ConsentController::class, 'storeConsent'])->name('ConsentStore');
Route::any('/consent/update/{consentId}', [ConsentController::class, 'updateConsent'])->name('ConsentUpdate');
Route::any('/consent/approve/{consentId}', [ConsentController::class, 'approveConsent'])->name('ConsentApprove');
Route::any('/consent/release/{consentId}', [ConsentController::class, 'releaseConsent'])->name('ConsentRelease');
Route::any('/consent/view/{consentId}', [ConsentController::class, 'viewConsent'])->name('ConsentView');

// Affiliates
Route::get('/affiliate/list', [AffiliateController::class, 'index'])->name('AffiliateList');
Route::any('/affiliate/manage/{affiliateId}', [AffiliateController::class, 'manage'])->name('AffiliateManage');
Route::post('/affiliate/store', [AffiliateController::class, 'store'])->name('AffiliateStore');
Route::get('/affiliate/approve/{affiliateId}', [AffiliateController::class, 'approve'])->name('AffiliateApprove');
Route::get('/affiliate/unapprove/{affiliateId}', [AffiliateController::class, 'unapprove'])->name('AffiliateUnapprove');

// Products Affiliates
Route::get('/product-affiliates/list/{productId}', [ProductAffiliateController::class, 'index'])->name('ProductAffiliateList');
Route::get('/product-affiliates/delete/{affiliateId}/{productId}', [ProductAffiliateController::class, 'delete'])->name('ProductAffiliateDelete');

// Country Routes
Route::get('/country/list', [CountryController::class, 'index'])->name('CountryList');

// Subregion Routes
Route::get('/subregion/list', [SubregionController::class, 'index'])->name('SubregionList');

// Region Routes
Route::get('/region/list', [RegionController::class, 'index'])->name('RegionList');

// Language Routes
Route::get('/language/list', [LanguageController::class, 'index'])->name('LanguageList');
Route::get('/language/approve/{languageId}', [LanguageController::class, 'approve']);
Route::get('/language/unapprove/{languageId}', [LanguageController::class, 'unapprove']);

// LanguageText Routes
Route::get('/language-text/list', [LanguageTextController::class, 'index'])->name('LanguageTextList');
Route::get('/language-text/approve/{id}', [LanguageTextController::class, 'approve'])->name('LanguageApprove');
Route::get('/language-text/unapprove/{id}', [LanguageTextController::class, 'unapprove'])->name('LanguageUnpprove');
Route::get('/language-text/add', [LanguageTextController::class, 'store'])->name('LanguageTextAdd');
Route::post('/language-text/store', [LanguageTextController::class, 'store'])->name('LanguageTextStore');
Route::get('/language-text/manage/{lgId}', [LanguageTextController::class, 'manage'])->name('LanguageTextManage');
Route::any('/language-text/update/{lgId}', [LanguageTextController::class, 'update'])->name('LanguageTextUpdate');
Route::get('/language-text/delete/{lgId}', [LanguageTextController::class, 'destroy']);

// MasterAssay Routes
Route::middleware(['auth'])->controller(MasterAssayController::class)->prefix('master-assay')->group(function () {
    Route::get('/list', 'index')->name('MasterAssayList');
    Route::get('/add', 'store')->name('MasterAssayAdd');
    Route::post('/store', 'store')->name('MasterAssayStore');
    Route::get('/manage/{id}', 'manage')->name('MasterAssayManage');
    Route::any('/update/{id}', 'update')->name('MasterAssayUpdate');
    Route::get('/approve/{id}', 'approve')->name('MasterAssayApprove');
    Route::get('/unapprove/{id}', 'unapprove')->name('MasterAssayUnpprove');
});


// Results Routes
Route::get('/results/list', [ResultController::class, 'index'])->name('ResultList');
Route::get('/results/view/{id}', [ResultController::class, 'view']);

// Result Master Assay Routes
Route::get('/results-master-assay/list', [ResultMasterAssayController::class, 'index'])->name('ResultMasterAssayList');
Route::get('/results-master-assay/view/{id}', [ResultMasterAssayController::class, 'view']);

// Documentations
Route::get('/documentations/{branch}/{folder}/list', [DocumentationController::class, 'index'])->name('Documentation List');
Route::get('/documentation/{branch}/{id}', [DocumentationController::class, 'view'])->name('Documentation');

// Subscriptions History Routes
Route::get('/subscriptions-history/list', [SubscriptionsHistoryController::class, 'index'])->name('SubscriptionsHistory');

// User Subscriptions Routes
Route::get('/user-subscriptions/list', [UserSubscriptionsController::class, 'index'])->name('UserSubscriptions');
Route::get('/user-subscriptions/{id}', [UserSubscriptionsController::class, 'manage'])->name('UserSubscriptionsManage');

// Themes Routes
Route::get('/themes/list', [ThemeController::class, 'index'])->name('ThemesList');

// Themes Routes
Route::get('/images/list', [ImageController::class, 'index'])->name('ImagesList');

Auth::routes();
#endregion
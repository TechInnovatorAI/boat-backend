<?php

use App\Http\Controllers\ActionLogController;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupChildCreate;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupChildCreateStore;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupChildren;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupCreate;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupCreateStore;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupEdit;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupEditUpdate;
use App\Http\Controllers\Admin\ReqGroups\ReqGroupIndex;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeChildCreate;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeChildCreateStore;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeEdit;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeEditUpdate;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeParentCreate;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeParentCreateStore;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeParents;
use App\Http\Controllers\Admin\ReqNodes\ReqNodeShow;
use App\Http\Controllers\Admin\ReqNodes\ReqNodesIndex;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupChildCreate;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupChildCreateStore;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupChildEdit;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupChildEditUpdate;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupChildren;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupCreate;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupCreateStore;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupEdit;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupEditUpdate;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupGrandchildCreate;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupGrandchildCreateStore;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupGrandChildren;
use App\Http\Controllers\Admin\SpcGroups\SpcGroupParents;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeChildCreate;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeChildCreateStore;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeEdit;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeEditUpdate;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeParentCreate;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeParentCreateStore;
use App\Http\Controllers\Admin\SpcNodes\SpcNodeParents;
use App\Http\Controllers\Admin\SpcNodes\SpcNodesIndex;
use App\Http\Controllers\Admin\SpcNodeTypeMeasures\ModelMeasureIndex;
use App\Http\Controllers\Admin\Uom\UnitController;
use App\Http\Controllers\Admin\Uom\UnitConversionController;
use App\Http\Controllers\Admin\Uom\UomIndex;
use App\Http\Controllers\Admin\YachtSystemMeasures\YachtSystemNodeMeasureIndex;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\Ajax\MeasureUomsIndex;
use App\Http\Controllers\Ajax\SpcGroupChildIndex;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AppVersionController;
use App\Http\Controllers\AssayTemplateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CatalogYachtModelController;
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
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ResultMasterAssayController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubregionController;
use App\Http\Controllers\SubscriptionsHistoryController;
use App\Http\Controllers\SwitchTeamController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\User\UserContactController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\User\UserSubscriptionsController;
use App\Http\Controllers\Yacht\Web\Checklist\YachtChecklistIndex;
use App\Http\Controllers\Yacht\Web\Checklist\YachtChecklistSelectForm;
use App\Http\Controllers\Yacht\Web\Checklist\YachtChecklistSelectSubmit;
use App\Http\Controllers\Yacht\Web\Checklist\YachtChecklistShow;
use App\Http\Controllers\Yacht\Web\Crew\YachtCrewIndex;
use App\Http\Controllers\Yacht\Web\Document\YachtDocumentController;
use App\Http\Controllers\Yacht\Web\Document\YachtDocumentIndex;
use App\Http\Controllers\Yacht\Web\Event\YachtEventCreate;
use App\Http\Controllers\Yacht\Web\Event\YachtEventIndex;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureCreate;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureDestroy;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureEdit;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureIndex;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureSetDisplayUom;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureStore;
use App\Http\Controllers\Yacht\Web\Measure\YachtMeasureUpdate;
use App\Http\Controllers\Yacht\Web\System\Clone\YachtSystemCloneFromSpcNodeCreate;
use App\Http\Controllers\Yacht\Web\System\Clone\YachtSystemCloneFromSpcNodeCreateStore;
use App\Http\Controllers\Yacht\Web\System\Clone\YachtSystemCloneSelectSpcGroupChildren;
use App\Http\Controllers\Yacht\Web\System\Clone\YachtSystemCloneSelectSpcGroupParent;
use App\Http\Controllers\Yacht\Web\System\Clone\YachtSystemCloneSelectSpcNodeParent;
use App\Http\Controllers\Yacht\Web\System\YachtSystemChildren;
use App\Http\Controllers\Yacht\Web\System\YachtSystemIndex;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeCreate;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeCreateStore;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeEdit;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeEditUpdate;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeMeasureCreate;
use App\Http\Controllers\Yacht\Web\System\YachtSystemNodeMeasureCreateStore;
use App\Http\Controllers\Yacht\Web\System\YachtSystemParentCreate;
use App\Http\Controllers\Yacht\Web\System\YachtSystemParentCreateStore;
use App\Http\Controllers\Yacht\Web\System\YachtSystemParents;
use App\Http\Controllers\Yacht\Web\System\YachtSystemShow;
use App\Http\Controllers\Yacht\Web\YachtCreate;
use App\Http\Controllers\Yacht\Web\YachtCreateStore;
use App\Http\Controllers\Yacht\Web\YachtEdit;
use App\Http\Controllers\Yacht\Web\YachtEditUpdate;
use App\Http\Controllers\Yacht\Web\YachtFleet;
use App\Http\Controllers\Yacht\Web\YachtRequirementController1;
use App\Http\Controllers\Yacht\Web\YachtShow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\Admin\ReqGroups\ReqGroupController;

#temp solution for deeplink


#region Guest
Route::get('/', function () {
    return view('public.home');
});

Route::controller(ConsentNoAuthController::class)->group(function () {
    Route::get('/terms', 'index')->name('public.terms');
});

// Test admin Middleware
Route::get('/1', function () {
    return view('teamAdmin.index');
});

Route::middleware(['guest'])->controller(LoginController::class)->prefix('user')->group(function () {
    Route::get('signin', 'showUserSignin')->name('auth.signin');
    Route::post('signin', 'Login')->name('auth.login');
});

Route::redirect('/signin', '/dashboard');
Route::get('/login/forgotPassword', function () {
    return view('/auth/forgotPassword');
});
#endregion // guest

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
Route::get('teams/{id}', [TeamController::class, 'show']);
Route::get('teams/{teamId}/add-roles', [RoleController::class, 'create']);
Route::get('teams/{id}/edit', [TeamController::class, 'edit']);

#endregion

#region Teams Switcher
Route::middleware(['auth'])->group(function () {
    Route::get('/switch-team/{team}', SwitchTeamController::class)->name('switch.team');
});
#endregion

#region Users
// User Create
Route::group(['middleware' => ['can:Create user']], function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

// User Show
Route::middleware(['can:View user'])->group(function () {
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
// User Edit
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

#region Password Reset
// Reset Password
Route::get('/app/reset-password', [AuthController::class, 'appResetPassword']);
Route::post('/app/store-password/', [AuthController::class, 'appStorePassword']);
Route::get('/app/verify', [AuthController::class, 'verify']);
#endregion
#region Deeplinks 

Route::get('/deeplink/{path}', function (Request $request, $path) {

    // Get query params as key=value string
    $queryParams = $request->query();
    $queryString = http_build_query($queryParams);

    // custom scheme -> cat0app://path?param1=...&param2=...
    $customScheme = "cat0app://" . ltrim($path, '/');
    if (!empty($queryString)) {
        $customScheme .= '?' . $queryString;
    }

    // fallback URL -> https://cat0app.com/path?param1=...&param2=...
    //$fallbackUrl = rtrim(env('APP_URL'), '/') . '/' . ltrim($path, '/');
    $fallbackUrl = rtrim('http://192.168.1.33:9000/', '/') . '/' . ltrim($path, '/');
    if (!empty($queryString)) {
        $fallbackUrl .= '?' . $queryString;
    }

    return response()->view('deeplink', [
        'customScheme' => $customScheme,
        'fallbackUrl' => $fallbackUrl,
        'path' => $path,
        'params' => $queryParams
    ]);
})->where('path', '.*');
#endregion

#region admin Dashboard
Route::get('/{user}/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
#endregion

#region App CatalogStatus & Data
// App CatalogStatus Routes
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

// Documentations
Route::get('/documentations/{branch}/{folder}/list', [DocumentationController::class, 'index'])->name('Documentation List');
Route::get('/documentation/{branch}/{id}', [DocumentationController::class, 'view'])->name('Documentation');

// Themes Routes
Route::get('/themes/list', [ThemeController::class, 'index'])->name('ThemesList');

// Themes Routes
Route::get('/images/list', [ImageController::class, 'index'])->name('ImagesList');
#endregion // App CatalogStatus & Data

#region Medical
Route::get('/diagnoses-illness/list', [DiagnosesIllnessController::class, 'index'])->name('DiagnosesIllnessList');
Route::any('/diagnoses-illness/manage/{diagnosesIllnessId}', [DiagnosesIllnessController::class, 'manage'])->name('DiagnosesIllnessManage');
Route::any('/diagnoses-illness/update/{id}', [DiagnosesIllnessController::class, 'update'])->name('DiagnosesIllnessUpdate');
Route::get('/diagnoses-illness/add', [DiagnosesIllnessController::class, 'store'])->name('DiagnosesIllnessAdd');
Route::post('/diagnoses-illness/store', [DiagnosesIllnessController::class, 'store'])->name('DiagnosesIllnessStore');
##endregion

##region Products - Diagnostic
// Brand Routes
Route::get('/brands/list', [BrandController::class, 'index'])->name('BrandList');
Route::post('/brand/store', [BrandController::class, 'store'])->name('BrandStore');
Route::any('/brand/manage/{brandId}', [BrandController::class, 'manage'])->name('BrandManage');
Route::get('/brand/approve/{brandId}', [BrandController::class, 'approve'])->name('BrandApprove');
Route::get('/brand/unapprove/{brandId}', [BrandController::class, 'unapprove'])->name('BrandUnapprove');


// Product Routes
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

// Product Category Routes
Route::get('/product-categories/list', [ProductCategoryController::class, 'index'])->name('ProductCategoryList');
Route::post('/product-category/store', [ProductCategoryController::class, 'store'])->name('ProductCategoryStore');
Route::any('/product-category/manage/{productCategoryId}', [ProductCategoryController::class, 'manage'])->name('ProductCategoryManage');
Route::get('/product-category/approve/{productCategoryId}', [ProductCategoryController::class, 'approve'])->name('ProductCategoryApprove');
Route::get('/product-category/unapprove/{productCategoryId}', [ProductCategoryController::class, 'unapprove'])->name('ProductCategoryUnapprove');

// Product Document Routes
Route::get('/documents/list/{productId}', [DocumentController::class, 'index'])->name('DocumentList');
Route::any('/document/store/{productId}', [DocumentController::class, 'store'])->name('DocumentStore');
Route::get('/document/delete/{documentId}/{productId}', [DocumentController::class, 'delete'])->name('DocumentDelete');
Route::get('/document/download/{documentId}', [DocumentController::class, 'download'])->name('DocumentDownload');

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

// AssayTemplate Routes
Route::get('/assay-templates/list/{productId}', [AssayTemplateController::class, 'index'])->name('AssayTemplateList');
Route::any('/assay-template/store/{productId}', [AssayTemplateController::class, 'store'])->name('AssayTemplateStore');
Route::any('/assay-template/column/store/{templateId}', [AssayTemplateController::class, 'columnStore'])->name('AssayTemplateColumnStore');
Route::any('/assay-template/row-reorder/{productId}', [AssayTemplateController::class, 'rowReorder'])->name('AssayTemplateRowReorder');
Route::post('/assay-template/check', [AssayTemplateController::class, 'check'])->name('AssayTemplateCheck');
Route::get('/assay-template/delete/{templateId}', [AssayTemplateController::class, 'delete'])->name('AssayTemplateDelete');
Route::any('/assay-template/manage/{templateId}', [AssayTemplateController::class, 'manage'])->name('AssayTemplateManage');
Route::get('/assay-template/column/delete/{templateId}', [AssayTemplateController::class, 'columnDelete'])->name('AssayTemplateColumnDelete');
##endregion // Products - Diagnostic

#region Catalog Requirements
#region ReqGroups
Route::group(['middleware' => 'auth', 'prefix' => 'requirement-groups'], function () {
    Route::get('/', ReqGroupIndex::class)->name('requirement.group.index');
    Route::get('/create', ReqGroupCreate::class)->name('requirement.group.create');
    Route::post('', ReqGroupCreateStore::class)->name('requirement.group.store');
    Route::get('/{group}/children', ReqGroupChildren::class)->name('requirement.group.children');
    Route::get('/{group}/edit', ReqGroupEdit::class)->name('requirement.group.edit');
    Route::put('/{group}', ReqGroupEditUpdate::class)->name('requirement.group.update');
    Route::get('/{group}/create-child', ReqGroupChildCreate::class)->name('requirement.group.child.create');
    Route::post('/{group}/create-child', ReqGroupChildCreateStore::class)->name('requirement.group.child.save');
});
#endregion

#region ReqNodes
Route::group(['middleware' => 'auth', 'prefix' => 'requirement-groups/{group}/'], function () {
    Route::get('/', ReqNodeParents::class)->name('requirement.node.parents');
    Route::get('parent/{parent}', ReqNodesIndex::class)->name('requirement.node.children');
    Route::get('/create', ReqNodeParentCreate::class)->name('requirement.node.parent.create');
    Route::post('', ReqNodeParentCreateStore::class)->name('requirement.node.parent.store');
    Route::get('/{parent}/{node}', ReqNodeShow::class)->name('requirement.node.show');
    Route::get('/{parent}/{node}/edit', ReqNodeEdit::class)->name('requirement.node.edit');
    Route::post('/{parent}/{node}', ReqNodeEditUpdate::class)->name('requirement.node.update');
    Route::get('/{parent}/{node}/create-child', ReqNodeChildCreate::class)->name('requirement.node.child.create');
    Route::post('/{parent}/{node}/create-child', ReqNodeChildCreateStore::class)->name('requirement.node.child.store');
});
#endregion
#endregion // end requirements

#region Catalog Specifications
#region SpecGroup
Route::group(['middleware' => 'auth', 'prefix' => 'specification-groups'], function () {
    // Level 0 - Group
    Route::get('/', SpcGroupParents::class)->name('specification.group.index');
    Route::get('/create', SpcGroupCreate::class)->name('specification.group.create');
    Route::post('', SpcGroupCreateStore::class)->name('specification.group.store');
    Route::get('/{group}/edit', SpcGroupEdit::class)->name('specification.group.edit');
    Route::put('/{group}', SpcGroupEditUpdate::class)->name('specification.group.update');
    // Level 1 - Children
    Route::get('/{group}', SpcGroupChildren::class)->name('specification.group.children');
    Route::get('/{group}/create-child', SpcGroupChildCreate::class)->name('specification.group.child.create');
    Route::post('/{group}/create-child', SpcGroupChildCreateStore::class)->name('specification.group.child.save');
    Route::get('/{group}/child-edit', SpcGroupChildEdit::class)->name('specification.group.child.edit');
    Route::put('/{group}', SpcGroupChildEditUpdate::class)->name('specification.group.child.update');
    // Level 2 - GrandChildren
    Route::get('/{group}/{group2}', SpcGroupGrandChildren::class)->name('specification.group.grandchildren');
    Route::get('/{group}/{group2}/create-child', SpcGroupGrandchildCreate::class)->name('specification.group.grandchild.create');
    Route::post('/{group}/{group2}/create-child', SpcGroupGrandchildCreateStore::class)->name('specification.group.grandchild.save');
    Route::get('//{group}/{group2}/parent-nodes', SpcNodeParents::class)->name('specification.group.nodes.parents');
});
#endregion

#region SpcNodes
Route::group(['middleware' => 'auth', 'prefix' => 'specifications-groups/{group}/nodes'], function () {


    Route::get('/', SpcNodesIndex::class)->name('specification.nodes.index');
    Route::get('/create', SpcNodeParentCreate::class)->name('specification.node.parent.create');
    Route::post('', SpcNodeParentCreateStore::class)->name('specification.node.parent.store');
    Route::get('/{node}/edit', SpcNodeEdit::class)->name('specification.node.edit');
    Route::put('/{node}/edit', SpcNodeEditUpdate::class)->name('specification.node.update');
    Route::get('/{node}/create-child', SpcNodeChildCreate::class)->name('specification.node.child.create');
    Route::post('/{node}/create-child', SpcNodeChildCreateStore::class)->name('specification.node.child.store');
});
#endregion
#endregion // end specifications



#region Consent
Route::get('/consent/list', [ConsentController::class, 'getConsentList'])->name('ConsentList');
Route::any('/consent/store', [ConsentController::class, 'storeConsent'])->name('ConsentStore');
Route::any('/consent/update/{consentId}', [ConsentController::class, 'updateConsent'])->name('ConsentUpdate');
Route::any('/consent/approve/{consentId}', [ConsentController::class, 'approveConsent'])->name('ConsentApprove');
Route::any('/consent/release/{consentId}', [ConsentController::class, 'releaseConsent'])->name('ConsentRelease');
Route::any('/consent/view/{consentId}', [ConsentController::class, 'viewConsent'])->name('ConsentView');
#endregion

#region eCommerce
// Affiliates
Route::get('/affiliate/list', [AffiliateController::class, 'index'])->name('AffiliateList');
Route::any('/affiliate/manage/{affiliateId}', [AffiliateController::class, 'manage'])->name('AffiliateManage');
Route::post('/affiliate/store', [AffiliateController::class, 'store'])->name('AffiliateStore');
Route::get('/affiliate/approve/{affiliateId}', [AffiliateController::class, 'approve'])->name('AffiliateApprove');
Route::get('/affiliate/unapprove/{affiliateId}', [AffiliateController::class, 'unapprove'])->name('AffiliateUnapprove');

// Products Affiliates
Route::get('/product-affiliates/list/{productId}', [ProductAffiliateController::class, 'index'])->name('ProductAffiliateList');
Route::get('/product-affiliates/delete/{affiliateId}/{productId}', [ProductAffiliateController::class, 'delete'])->name('ProductAffiliateDelete');

// Subscriptions History Routes
Route::get('/subscriptions-history/list', [SubscriptionsHistoryController::class, 'index'])->name('SubscriptionsHistory');

// User Subscriptions Routes
Route::get('/user-subscriptions/list', [UserSubscriptionsController::class, 'index'])->name('UserSubscriptions');
Route::get('/user-subscriptions/{id}', [UserSubscriptionsController::class, 'manage'])->name('UserSubscriptionsManage');
#endregion

#region Master Data

#region Catalog Companies
Route::get('/companies/list', [CompanyController::class, 'index'])->name('admin.company.index');
Route::post('/company/store', [CompanyController::class, 'store'])->name('CompanyStore');
Route::any('/company/{companyId}', [CompanyController::class, 'show'])->name('admin.company.show');

Route::get('/company/approve/{companyId}', [CompanyController::class, 'approve']);
Route::get('/company/unapprove/{companyId}', [CompanyController::class, 'unapprove']);
#endregion

#region Country
Route::get('/country/list', [CountryController::class, 'index'])->name('CountryList');

// Subregion Routes
Route::get('/subregion/list', [SubregionController::class, 'index'])->name('SubregionList');

// Region Routes
Route::get('/region/list', [RegionController::class, 'index'])->name('RegionList');
#endregion

#region UOM
Route::group(['middleware' => 'auth', 'prefix' => 'admin/uom'], function () {
    Route::get('/', UomIndex::class)->name('uom.index');
    Route::get('/model', ModelMeasureIndex::class)->name('model.measure.index');

    Route::post('/store', [UnitController::class, 'store'])->name('UnitStore');
    Route::any('/edit/{uom}', [UnitController::class, 'manage'])->name('UnitManage');
    Route::get('/edit/approve/{uom}', [UnitController::class, 'approve'])->name('UnitApprove');
    Route::get('/edit/unapprove/{uom}', [UnitController::class, 'unapprove'])->name('UnitUnapprove');
});
#endregion

#region Language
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
#endregion

#region Results
Route::get('/results/list', [ResultController::class, 'index'])->name('ResultList');
Route::get('/results/view/{id}', [ResultController::class, 'view']);

// Result Master Assay Routes
Route::get('/results-master-assay/list', [ResultMasterAssayController::class, 'index'])->name('ResultMasterAssayList');
Route::get('/results-master-assay/view/{id}', [ResultMasterAssayController::class, 'view']);
#endregion

#region Auth Routes (including logout)
Auth::routes();
#endregion

#region Yacht Model by make
Route::get('/get-yacht-models/{makeId}', [CatalogYachtModelController::class, 'getByMake']);
#endregion

#region Yacht Models - admin
Route::get('/yacht', [CatalogYachtModelController::class, 'index'])->name('admin.yacht.index');
Route::get('/yacht/create/', [CatalogYachtModelController::class, 'create'])->name('admin.yacht.create');
Route::post('/yacht/create/', [CatalogYachtModelController::class, 'store'])->name('admin.yacht.store');
Route::get('/yacht/{id}', [CatalogYachtModelController::class, 'show'])->name('admin.yacht.show');
Route::get('/yacht/{id}/edit', [CatalogYachtModelController::class, 'edit'])->name('admin.yacht.edit');
Route::put('/yacht/{id}/edit', [CatalogYachtModelController::class, 'update'])->name('yacht.update');
#endregion
#endregion

#region Users
#region User Dashboard
Route::controller(UserDashboardController::class)->group(function () {
    Route::get('/user/{user}/dashboard', 'index')->name('user.dashboard.index');
});
#endregion

#region Profile
Route::get('/profile', [UserProfileController::class, 'show'])->name('user.profile.show');
Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('user.profile.edit');
Route::put('/profile/edit', [UserProfileController::class, 'update'])->name('user.profile.update');
#endregion

#region Contacts
Route::group(['middleware' => 'auth', 'prefix' => 'user/contact'], function () {
    Route::get('/', [UserContactController::class, 'index'])->name('user.contact.index');
    Route::get('/{id}', [UserContactController::class, 'show'])->name('user.contact.show');
    Route::get('/edit', [UserContactController::class, 'edit'])->name('user.contact.edit');
    Route::put('/edit', [UserContactController::class, 'update'])->name('user.contact.update');
});
#endregion

#region Requirements
Route::get('/user/requirements', [YachtRequirementController1::class, 'index'])->name('user.requirement.index');
Route::get('/user/requirements/{id}', [YachtRequirementController1::class, 'show'])->name('user.requirement.show');
Route::get('user/requirement/create/', [YachtRequirementController1::class, 'create'])->name('user.requirement.create');
Route::post('user/requirement/create/', [YachtRequirementController1::class, 'store'])->name('user.requirement.store');
Route::get('/user/requirements/edit', [YachtRequirementController1::class, 'edit'])->name('user.profile.edit');
Route::put('/user/requirements/edit', [YachtRequirementController1::class, 'update'])->name('user.profile.update');
#endregion

#endregion // end requirements

#region Yacht

#region Yacht
Route::group(['middleware' => 'auth', 'prefix' => 'user/{user}'], function () {
    Route::get('/fleet', YachtFleet::class)->name('fleet.index');
    Route::get('/yacht/create', YachtCreate::class)->name('yacht.create');
    Route::post('/yacht/create', YachtCreateStore::class)->name('yacht.store');
    Route::get('/yacht/{yacht}', YachtShow::class)->name('yacht.show');
    Route::get('/yacht/{yacht}/edit', YachtEdit::class)->name('yacht.edit');
    Route::put('/yacht/{yacht}/edit', YachtEditUpdate::class)->name('yacht.update');
});
#endregion

#region Yacht Measures
Route::group(['middleware' => 'auth', 'prefix' => 'user/{user}/yacht/{yacht}/measures'], function () {
    Route::get('/',YachtMeasureIndex::class)->name('yacht.measure.index');
    Route::get('/create',      YachtMeasureCreate::class)->name('yacht.measure.create');
    Route::post('/',           YachtMeasureStore::class)->name('yacht.measure.store');
    Route::get('/{measure}/edit', YachtMeasureEdit::class)->name('yacht.measure.edit');
    Route::put('/{measure}',   YachtMeasureUpdate::class)->name('yacht.measure.update');
    Route::delete('/{measure}',YachtMeasureDestroy::class)->name('yacht.measure.destroy');

    Route::patch('/{measure}/display-uom', YachtMeasureSetDisplayUom::class)->name('yacht.measure.display_uom');
});
#endregion

#region Yacht Events
Route::group(['middleware' => 'auth', 'prefix' => 'user/{user}/yacht/{yacht}/events'], function () {
    Route::get('/',YachtEventIndex::class)->name('yacht.event.index');
    Route::get('/checklist/select',YachtChecklistSelectForm::class)->name('yacht.checklist.select.form');
    Route::post('/checklist/select',YachtChecklistSelectSubmit::class)->name('yacht.checklist.select.submit');
    Route::get('/checklist/{checklist}',YachtChecklistShow::class)->name('yacht.checklist.show');
    Route::get('/create',      YachtEventCreate::class)->name('yacht.event.create');
 //   Route::get('/{checklists}/checklist',      YachtChecklists::class)->name('yacht.checklist.index');


    // Route::get('/clone', YachtSystemCloneSelectSpcGroupParent::class)->withoutScopedBindings()->name('yacht.system.clone.select.parent');

    /*
    Route::post('/',           YachtMeasureStore::class)->name('yacht.measure.store');
    Route::get('/{measure}/edit', YachtMeasureEdit::class)->name('yacht.measure.edit');
    Route::put('/{measure}',   YachtMeasureUpdate::class)->name('yacht.measure.update');
    Route::delete('/{measure}',YachtMeasureDestroy::class)->name('yacht.measure.destroy');

    Route::patch('/{measure}/display-uom', YachtMeasureSetDisplayUom::class)->name('yacht.measure.display_uom');
    */
});
#endregion


#region ajax
Route::get('/ajax/measures/{measure}/uoms', MeasureUomsIndex::class)->name('ajax.measure.uoms');
Route::get('/ajax/spcGroups/{spcGroup}/children', SpcGroupChildIndex::class)->name('ajax.spcgroup.child');
#endregion

#region Yacht Systems
Route::middleware('auth')->prefix('user/{user}/yacht/{yacht}/system')->scopeBindings()->group(function () {
    // Index System Nodes
    Route::get('/', YachtSystemParents::class)->name('yacht.system.parents');
    Route::get('/allNodes', YachtSystemIndex::class)->name('yacht.system.index');
    Route::get('/create', YachtSystemParentCreate::class)->withoutScopedBindings()->name('yacht.system.parent.create');
    Route::post('/store', YachtSystemParentCreateStore::class)->withoutScopedBindings()->name('yacht.system.parent.store');
    Route::get('/select', YachtSystemCloneSelectSpcGroupParent::class)->withoutScopedBindings()->name('yacht.system.clone.select.parent');
    Route::get('/{yachtSystemNode}', YachtSystemShow::class)->name('yacht.system.show');
    Route::get('/{parent}', YachtSystemChildren::class)->name('yacht.system.children');

    // Clone>Select SpcGrp
    Route::get('/groups/{group}', YachtSystemCloneSelectSpcGroupChildren::class)->withoutScopedBindings()->name('yacht.system.clone.select.children');
    // Clone>Select>SpcNode
    Route::get('/groups/{group}/{group2}', YachtSystemCloneSelectSpcNodeParent::class)->withoutScopedBindings()->name('yacht.system.clone.select.node.parent');
    // Clone Node
    Route::get('/clone/from-spc/{spcNode}', YachtSystemCloneFromSpcNodeCreate::class)
        ->withoutScopedBindings()->whereNumber('spcNode')->name('yacht.system.clone.from-spcNode.create');
    Route::post('/system/clone/from-spcNode/{spcNode}', YachtSystemCloneFromSpcNodeCreateStore::class)
        ->withoutScopedBindings()->whereNumber('spcNode')->name('yacht.system.clone.from-spcNode.store');
});
#endregion

#region Yacht System Nodes
Route::middleware('auth')->prefix('user/{user}/yacht/{yacht}/system/{yachtSystemNode}')->scopeBindings()->group(function () {
        // Create System Node
    Route::get('/create', YachtSystemNodeCreate::class)->name('yacht.system.node.create');
    Route::post('/store', YachtSystemNodeCreateStore::class)->name('yacht.system.node.store');
    // Edit System Node
    Route::get('/edit', YachtSystemNodeEdit::class)->name('yacht.system.node.edit');
    Route::put('/edit', YachtSystemNodeEditUpdate::class)->name('user.yacht.system.node.update');
    // Measures
    Route::get('/measure/create', YachtSystemNodeMeasureCreate::class)->name('yacht.system.node.measure.create');
    Route::post('/measure/create', YachtSystemNodeMeasureCreateStore::class)->name('yacht.system.node.measure.store');
});

#endregion
#region Yacht Crew
Route::group(['middleware' => 'auth', 'prefix' => 'user/yacht/{yacht}/crew'], function () {
    // Route::get('/create/', [YachtOwnerController::class, 'createCrew'])->name('user.yacht.crew.create');
    //  Route::post('/create/', [YachtOwnerController::class, 'storeCrew'])->name('user.yacht.crew.store');

    Route::get('/', YachtCrewIndex::class)->name('yacht.crew.show');

//     Route::get('/edit', [YachtOwnerController::class, 'editCrew'])->name('user.yacht.crew.edit');
//     Route::put('/edit', [YachtOwnerController::class, 'updateCrew'])->name('user.yacht.crew.update');
});
#endregion

#region Yacht Documents
Route::group(['middleware' => 'auth', 'prefix' => 'user/{user}/yacht/{yacht}/documents'], function () {
    Route::get('/', YachtDocumentIndex::class)->name('yacht.document.index');

});
#endregion

#endregion // end Yachts


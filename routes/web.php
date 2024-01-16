<?php

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\StanController;
use App\Http\Controllers\ScaleController;
use App\Http\Controllers\WaterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DecodeController;
use App\Http\Controllers\PostUserController;
use App\Http\Controllers\DynamicPageDataController;
use App\Http\Controllers\BtnController;
use App\Http\Controllers\KodeController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NukeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\JWTAuthenticate;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\OOController;
use App\Http\Controllers\KlassController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfController;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

//use Illuminate\Support\Facades\Log;

//Route::get('/apps/spr_users/list', [UserController::class, 'getUserlistSpr']);
//Route::get('/apps/spr_adroo/list', [OOController::class, 'getSprOOAdrList'])->name('spr_ooadr.list');// без пагинации



Route::get('/reset-password/{token}', function (string $token) {
    return view('application');
})->middleware('guest')->name('password.reset');


Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);


    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
                ? response()->json([
                    'message' => 'OK', ], 200)
                :response()->json([
                    'message' => 'Unauthorized',
                    'errors' => ['email' =>   __($status),],
                    
                ], 401);
})->middleware('guest')->name('password.update');



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Route::get('/apps/spr_users/list', [UserController::class, 'getUserlistSpr']);






Route::post('/apps/users/update', [UserController::class, 'UserUpdate']);
Route::post('/apps/users/adduser', [UserController::class, 'UserAdd']);


//Route::get('/apps/monitor/getMonitorProfTable', [MonitorController::class, 'getMonitorProfTable']);

//Route::post('/apps/prof/storeThemeFile', [ProfController::class, 'storeThemeFile']);



//Route::get('/apps/rezult_array/getp', [DecodeController::class, 'getRezDecodedArray'])->name('rez.decoded_arrayp');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/apps/tech/updateOOKodes', [ServiceController::class, 'updateOOKodes']);
    Route::get('/apps/tech/updateOOpretables', [ServiceController::class, 'updateOOpretable']);
    Route::get('/apps/tech/updateMonitoringTable', [ServiceController::class, 'updateMonitoringTable']);
    Route::get('/apps/tech/decodeRezultSave', [ServiceController::class, 'decodeRezultSave']);
    Route::get('/apps/tech/addFromTest', [ServiceController::class, 'addFromTest']);
    Route::get('/apps/tech/addFromTestk', [ServiceController::class, 'addFromTestk']);
    Route::get('/apps/tech/addFromTestr', [ServiceController::class, 'addFromTestr']);
    Route::get('/apps/tech/decodeRezultDel', [ServiceController::class, 'decodeRezultDel']);
    Route::get('/apps/login/log', [AccessController::class, 'getLoginLog']);

    /*Route::get('/apps/monitor/getSptReportItog', function () {

        $users = MonitorController::getSptReportItog()->get();

        $showPerPage = 20;

        $paginated = PaginationHelper::paginate($users, $showPerPage);

        return $paginated;
    });
    */

    Route::get('/apps/nuke/index', [NukeController::class, 'index']);

    Route::get('/apps/prof/getThemeFile', [ProfController::class, 'getThemeFile']);
    Route::post('/apps/prof/storeThemeFile', [ProfController::class, 'storeThemeFile']);


    Route::get('/apps/spt/getSptCheckList', [ProfController::class, 'getSptCheckList']);
    Route::post('/apps/prof/storeSptCheckList', [ProfController::class, 'storeSptCheckList']);

    Route::get('/apps/monitor/getProfMonitor', [MonitorController::class, 'getProfMonitor']);
    Route::get('/apps/monitor/getMonitorSpt', [MonitorController::class, 'getMonitorSpt']);
    Route::get('/apps/monitor/getMonitorPmo', [MonitorController::class, 'getMonitorPMO']);
    Route::get('/apps/monitor/getMonitorProf', [MonitorController::class, 'getMonitorProf']);
    Route::get('/apps/monitor/getSptReportItog', [MonitorController::class, 'getSptReportItog']);
    Route::get('/apps/monitor/getSptReportSchoolItog', [MonitorController::class, 'getSptReportSchoolItog']);
    Route::get('/apps/monitor/getPMOReportAItog', [MonitorController::class, 'getPMOReportAItog']);

    Route::get('/apps/monitor/getMonitorProfTable', [MonitorController::class, 'getMonitorProfTable']);
    Route::get('/apps/monitor/getSptMonDownTables', [MonitorController::class, 'getSptMonDownTables']);

    Route::get('/apps/test/idtoexcel', [TestController::class, 'idtoexcel']);// /apps/testresults/klass/12/3
    Route::get('/apps/prof/testexcel', [TestController::class, 'testexcel']);
    Route::get('/apps/monitor/getSptReportItogXls', [ReportController::class, 'getSptReportItogXls']);
    Route::get('/apps/monitor/getSptReportItogRisk', [ReportController::class, 'getSptReportItogRisk']);
        Route::get('/apps/monitor/getSptReportSchoolItogXls', [ReportController::class, 'getSptReportSchoolItogXlsx']);
    Route::get('/apps/monitor/getSptReportAttXls', [ReportController::class, 'getSptReportAttXls']);
    Route::get('/apps/monitor/getSptProfMonitoringXlsx', [ReportController::class, 'getSptProfMonitoringXlsx']);
    Route::get('/apps/test/nukeExport', [ReportController::class, 'getnukeExport']);


    Route::get('/apps/rezult/getSptRezKodeXlsx', [ReportController::class, 'getSptRezKodeXlsx']);
    //расшифровка стартового массива
    Route::get('/apps/rezult/getSptQListXlsx', [ReportController::class, 'getSptQListXlsx']);
    Route::get('/apps/rezult/getResultXlsx', [TestController::class, 'exportPersonalResult']);
    
    Route::get('/apps/access/getAcccessListXlsx', [ReportController::class, 'getAcccessListXlsx']);




    Route::get('/apps/monitor/getJ1_1xlsx', [ReportController::class, 'getJ1_1xlsx']);
    Route::get('/apps/monitor/getJ2_1xlsx', [ReportController::class, 'getJ2_1xlsx']);
    Route::get('/apps/monitor/getJ3_1xlsx', [ReportController::class, 'getJ3_1xlsx']);

    Route::get('/apps/monitor/getJ1_red1xlsx', [ReportController::class, 'getJ1_red1xlsx']);
    Route::get('/apps/monitor/getJ1_red2xlsx', [ReportController::class, 'getJ1_red2xlsx']);
    Route::get('/apps/monitor/getJ1_green1xlsx', [ReportController::class, 'getJ1_green1xlsx']);

    Route::get('/apps/monitor/getJ2_red1xlsx', [ReportController::class, 'getJ2_red1xlsx']);
    Route::get('/apps/monitor/getJ2_red2xlsx', [ReportController::class, 'getJ2_red2xlsx']);
    Route::get('/apps/monitor/getJ2_green1xlsx', [ReportController::class, 'getJ2_green1xlsx']);

    Route::get('/apps/monitor/getJ3_red1xlsx', [ReportController::class, 'getJ3_red1xlsx']);
    Route::get('/apps/monitor/getJ3_red2xlsx', [ReportController::class, 'getJ3_red2xlsx']);
    Route::get('/apps/monitor/getJ3_green1xlsx', [ReportController::class, 'getJ3_green1xlsx']);


    Route::get('/apps/prof/getProfCheckListToFill', [ProfController::class, 'getProfCheckListToFill']);
    Route::post('/apps/prof/checkstore', [ProfController::class, 'storeCheckList']);
    Route::get('/apps/prof/getcheck_profile', [ProfController::class, 'getProfCheckList']);

    Route::get('/apps/rezults/{id}', [DecodeController::class, 'getRezDecoded'])->name('rez.decoded');
    Route::post('/apps/rezult_array/get', [DecodeController::class, 'getRezDecodedArray'])->name('rez.decoded_array');


    Route::get('/apps/rezult_array/getblade', [DecodeController::class, 'getRezDecodedArrayBlade'])->name('test.balde');

    //Route::get('/apps/rezult_array/get', [DecodeController::class, 'getRezDecodedArray'])->name('rez.decoded_array');

    Route::get('/apps/spr_status/list', [BtnController::class, 'getSprStatusList'])->name('spr_status.list');
    Route::get('/apps/spr_access_status/list', [BtnController::class, 'getSprAccStatusList'])->name('spr_accstatus.list');

    Route::get('/apps/spr_access/list', [BtnController::class, 'getSprAccessList'])->name('spr_access.list');
    Route::get('/apps/spr_scales/list', [BtnController::class, 'getSprScalesList'])->name('spr_scales.list');
    Route::get('/apps/spr_faktor/list', [BtnController::class, 'getSprFaktorList'])->name('spr_faktor.list');
    Route::get('/apps/spr_type/list', [BtnController::class, 'getSprTypeList'])->name('spr_type.list');
    Route::get('/apps/spr_sex/list', [BtnController::class, 'getSprSexList'])->name('spr_sex.list');
    Route::get('/apps/spr_mrsd/list', [BtnController::class, 'getSprMrsdList'])->name('spr_mrsd.list');
    Route::get('/apps/spr_okrug/list', [BtnController::class, 'getSprOkrugList'])->name('spr_okrug.list');
    Route::get('/apps/spr_utype/list', [BtnController::class, 'getSpruTypeList'])->name('spr_utype.list');
    Route::get('/apps/spr_pactype/list', [BtnController::class, 'getSprProfActionsType'])->name('spr_actype.list');
    Route::get('/apps/spr_chstatus/list', [BtnController::class, 'getCheckStatusList']);
    Route::get('/apps/spr_watstatus/list', [BtnController::class, 'getWatersStatusList']);
    Route::get('/apps/spr_pmootkaz/list', [BtnController::class, 'getPMOOtkazList']);




//    Route::get('/apps/spr_oop/list', [OOController::class, 'getOOList'])->name('spr_oop.list');
    Route::get('/apps/oo_info/oolistspr', [OOController::class, 'getOOlistSpr']);

    Route::post('/apps/spr_oo/update', [OOController::class, 'UpdateSprOO']);
    Route::post('/apps/kodes/addNew', [KodeController::class, 'addNewKode']);
    Route::post('/apps/kodes/reNewKode', [KodeController::class, 'reNewKode']);

    Route::get('/apps/user_oo/list', [OOController::class, 'getUserOO'])->name('spr_user_oo.list');
    Route::post('/apps/user_oo/update', [OOController::class, 'updateOOuser']);
    Route::post('/apps/user_oo/user_oo', [OOController::class, 'storeOOuser']);


    Route::get('/apps/spr_buttons', [BtnController::class, 'getBTN_table'])->name('spr_buttons');
    Route::get('/apps/spr_cols', [BtnController::class, 'getGuideCols'])->name('spr_cols');

    Route::get('/apps/scales/list', [ScaleController::class, 'getScales'])->name('scales.list');
    Route::post('/apps/spr_scales/scale', [ScaleController::class, 'StoreScales']);
    Route::post('/apps/spr_scales/update', [ScaleController::class, 'UpdateScales']);
    Route::post('/apps/spr_scales/delete', [ScaleController::class, 'DeleteScales']);

    Route::post('/apps/userposts/userpost', [UserController::class, 'storeUserPosts']);
    Route::post('/apps/userposts/update', [UserController::class, 'UpdateUserPosts'])->name('userposts.update');
    Route::post('/apps/userposts/delete', [UserController::class, 'DeleteUserPosts']);

    Route::get('/apps/users/list', [UserController::class, 'getUserList']);
    Route::get('/apps/users/listsel', [UserController::class, 'getUserListSel']);


  Route::get('/apps/spr_users/list', [UserController::class, 'getUserlistSpr']);

    Route::get('/apps/watermark/list', [WaterController::class, 'getWaters'])->name('waters.list');
    Route::get('/apps/watermark/oolist', [WaterController::class, 'getWatersOO']);
    Route::get('/apps/watermark/getWatersAdmin', [WaterController::class, 'getWatersAdmin']);
    Route::post('/apps/watermark/SetF4date', [WaterController::class, 'SetF4date']);
    Route::post('/apps/watermark/SetF6Link', [WaterController::class, 'SetF6Link']);
    Route::get('/apps/watermark/getWatersAdr', [WaterController::class, 'getWatersAdr']);
    Route::post('/apps/watermark/checkOORek_box', [WaterController::class, 'checkOORek_box']);
    Route::post('/apps/watermark/checkOOConfirm_box', [WaterController::class, 'checkOOConfirm_box']);


    Route::get('/apps/usertypes/list', [UserController::class, 'getUserTypes'])->name('usertypes.list');
    Route::post('/apps/usertypes/usertype', [UserController::class, 'storeUserTypes']);
    //Route::post('/apps/usertypes/usertype', [UserController::class, 'AddUserTypes'])->name('usertypes.add');

    Route::post('/apps/usertypes/update', [UserController::class, 'UpdateUserTypes'])->name('usertypes.update');
    //Route::get('/apps/usertypes/{id}', [UserController::class, 'EditUserTypes'])->name('usertypes.edit');
    Route::post('/apps/usertypes/delete', [UserController::class, 'DeleteUserTypes']);
    Route::get('/apps/userposts/list', [PostUserController::class, 'getUserPosts'])->name('userposts.list');

    Route::get('/apps/spr_questions/list', [QuestionController::class, 'getQuestions'])->name('questions.list');
    Route::post('/apps/spr_questions/question', [QuestionController::class, 'StoreQuestions']);
    Route::post('/apps/spr_questions/update', [QuestionController::class, 'UpdateQuestions']);
    Route::post('/apps/spr_questions/delete', [QuestionController::class, 'DeleteQuestions']);

    Route::get('/apps/stans/list', [StanController::class, 'getStans'])->name('stans.list');
    Route::post('/apps/stans/stan', [StanController::class, 'StoreStans']);
    Route::post('/apps/stans/update', [StanController::class, 'UpdateStans']);

    Route::get('/apps/dynamicpage/instruction', [DynamicPageDataController::class, 'getInstructions'])->name('instructions.get');
    Route::post('/apps/dynamicpage/saveinstruction', [DynamicPageDataController::class, 'saveInstructions'])->name('instructions.save');

    Route::get('/apps/klass/update_progressi', [KlassController::class, 'UpdateKlassProgressI']);
    Route::get('/apps/klass/update_progress', [KlassController::class, 'UpdateKlassProgress']);
        Route::get('/apps/klass/getKlassRezult', [KlassController::class, 'getKlassRezult']);
    Route::get('/apps/klass/getKlassRezultP', [KlassController::class, 'getKlassRezultP']);

    Route::post('/apps/klass/progress', [KlassController::class, 'GetKlassProgress']);
    Route::post('/apps/klass/update', [KlassController::class, 'updateKlass']);
    Route::post('/apps/klass/delete', [KlassController::class, 'deleteKlass']);
    Route::post('/apps/klass/UpdateKlassPMO', [KlassController::class, 'UpdateKlassPMO']);


    Route::get('/apps/kodes/tokendelete', [KodeController::class, 'deletetoken']);

    Route::get('/apps/pmo/getPMOKlassList', [TestController::class, 'getPMOKlassList']);
    Route::get('/apps/pmo/getPMOKlassKodesList', [TestController::class, 'getPMOKlassKodesList']);


    Route::post('/apps/testresults/addklass', [TestController::class, 'storeNewKlass']);
    Route::post('/apps/testresults/getklasslist', [TestController::class, 'getKlassList']);
    Route::get('/apps/testresults/getklassKodeslist', [TestController::class, 'getKlassKodesList']);
    Route::get('/apps/testresults/getKlassKodesListRes', [TestController::class, 'getKlassKodesListRes']);



    Route::post('/apps/access/update', [AccessController::class, 'updateRequest']);
    Route::get('/apps/access/Requestlist', [AccessController::class, 'getRequestList']);

    Route::post('/apps/access/nullAccessRequest', [AccessController::class, 'nullAccessRequest']);
    Route::post('/apps/access/getAccessRequest', [AccessController::class, 'getAccessRequest']);
    Route::post('/apps/access/getAccessRezultsRequest', [AccessController::class, 'getAccessRezultsRequest']);
    Route::post('/apps/access/UpdAccessRequest', [AccessController::class, 'UpdAccessRequest']);
    Route::post('/apps/access/rejectAccessRequest', [AccessController::class, 'rejectAccessRequest']);
    Route::post('/apps/access/sendNewAccessPass', [AccessController::class, 'sendNewAccessPass']);
    Route::post('/apps/access/getModalAccess', [AccessController::class, 'getModalAccess']);

   // Route::post('/apps/users/update', [UserController::class, 'UserUpdate']);
    //Route::post('/apps/users/adduser', [UserController::class, 'UserAdd']);


    //Route::post('/apps/oo_info/oolist', [OOController::class, 'getOOlist']);
    Route::post('/apps/oo_info/oouser', [OOController::class, 'getOOuser']);
    Route::post('/apps/oo_info/ooadr', [OOController::class, 'getOOadr']);
    Route::post('/apps/oo_info/oo', [OOController::class, 'getOO']);

    Route::get('/apps/oo_info/ooadr_klasses', [OOController::class, 'getOOadrKlasses']);

    Route::post('/apps/kodes/check_pmo', [KodeController::class, 'checkUserKode_pmo']);
    Route::post('/apps/kodes/check_pmo_otkaz', [KodeController::class, 'checkUserKode_pmo_otkaz']);


    Route::post('/apps/kodes/check_so', [KodeController::class, 'checkUserKode_so']);
    Route::post('/apps/kodes/check_otk', [KodeController::class, 'checkUserKode_otk']);
    Route::post('/apps/kodes/check_no13', [KodeController::class, 'checkUserKode_no13']);
    Route::post('/apps/kodes/check_nouse', [KodeController::class, 'checkUserKode_nouse']);
    Route::post('/apps/kodes/check_nopos', [KodeController::class, 'checkUserKode_nopos']);

    Route::get('/apps/navigator/list', [ProfController::class, 'getNavigatorList']);
    Route::get('/apps/navigator/weekslist', [ProfController::class, 'getNavigatorWeeksList']);
    Route::get('/apps/navigator/themeslist', [ProfController::class, 'getNavigatorThemesList']);//список тем
    Route::post('/apps/navigator/actionslist', [ProfController::class, 'getNavigatorActionsList']);
    Route::post('/apps/navigator/addaction', [ProfController::class, 'storeNavigatorAction']);
    Route::post('/apps/navigator/updaction', [ProfController::class, 'updNavigatorAction']);

    Route::post('/apps/navigator/storereportactions', [ProfController::class, 'storeNavigatorReportActions']);
    Route::get('/apps/navigator/reportactionslist', [ProfController::class, 'NavigatorReportActions']);

    Route::post('/apps/test/blanklist', [TestController::class, 'getTestListBlankMetod']);
    Route::post('/apps/test/blankrezult', [TestController::class, 'storeTestBlankRezult']);

});

//маршруты в мидлваре для процесса тестирования
Route::group(['middleware' => JWTAuthenticate::class], function () {
    Route::get('/apps/kodes/testtoken', [KodeController::class, 'testtoken']);
    //Route::post('/apps/test/list', [TestController::class, 'getTestList']);
    Route::post('/apps/test/list', [TestController::class, 'getTestList2']);
    Route::post('/apps/test/config', [TestController::class, 'storeTestconfig']);
    Route::post('/apps/test/rezult', [TestController::class, 'storeTestRezult']);
    Route::post('/apps/test/error', [TestController::class, 'shitHappens']);

});


Route::get('/apps/spr_oo/list', [OOController::class, 'getSprOOList'])->name('spr_oo.list');// без пагинации
Route::get('/apps/spr_adroo/list', [OOController::class, 'getSprOOAdrList'])->name('spr_ooadr.list');// без пагинации
Route::get('/apps/spr_uadroo/list', [OOController::class, 'getSprOOUAdrList']);

Route::post('/apps/kodes/check', [KodeController::class, 'checkUserKode']);
Route::post('/apps/access/addRequest', [AccessController::class, 'storeNewRequest']);
Route::get('/apps/spr_post/list', [BtnController::class, 'getSprPostList'])->name('spr_post.list');


//Route::get('/', 'MainController@index')->name('home')->middleware('auth');
Route::get('/files/{type}/{id?}', 'FileController@index');

Route::post('files/add', 'FileController@store');
Route::post('files/edit/{id}', 'FileController@edit');
Route::post('files/delete/{id}', 'FileController@destroy');

Route::get('{any?}', function () {
    return view('application');
})->where('any', '.*');

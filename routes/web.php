<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\BtnController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\EventsController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\JWTAuthenticate;
use App\Http\Controllers\AccessController;
use Illuminate\Support\Facades\Auth;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;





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
            'message' => 'OK',
        ], 200)
        : response()->json([
            'message' => 'Unauthorized',
            'errors' => ['email' =>   __($status),],

        ], 401);
})->middleware('guest')->name('password.update');



Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');






Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    //  $request->fulfill();

    $user = User::findOrFail($request->id);

    if ($user->email_verified_at) {
        return redirect('home');
    }

    if (hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
        $user->markEmailAsVerified();
        return redirect('registered');
    }
})->middleware(['signed'])->name('verification.verify');



Route::post('/email/verification-notification', function (Request $request) {
   
    $request->user()->sendEmailVerificationNotification();

    return json_encode(['status'=>'ok']);
})->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');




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
Route::post('/apps/users/adduser2', [UserController::class, 'UserAdd2']);
/*
 * без авторизации
 *
 */
Route::get('/apps/event/listall_ext', [EventsController::class, 'getEventlistall_ext']);
Route::get('/apps/spr_action_types/list', [ServiceController::class, 'getSprActionTypesList']);
Route::get('/apps/spr_action_formats/list', [ServiceController::class, 'getSprActionFormatsList']);
Route::get('/apps/spr_ages/list', [ServiceController::class, 'getSprAgesList']);
Route::get('/apps/event/getcountperDay', [ServiceController::class, 'countperDay']);
Route::get('/apps/event/get', [ServiceController::class, 'getEvent']);
Route::get('/apps/event/listlike_ext', [EventsController::class, 'getEventsLike_ext']);
Route::get('/apps/event/eventsregList', [EventsController::class, 'getEventsRegList']);
Route::get('/apps/event/eventspartList', [EventsController::class, 'getEventsPartList']);
Route::get('/apps/event/getcarousel', [EventsController::class, 'getEventsCarousel_ext']);

Route::post('/apps/mail/sendmain', [ServiceController::class, 'MailFromMain']);

/*
 * c авторизацией
 *
 */
Route::group(['middleware' => 'auth:sanctum'], function () {

    Route::get('/apps/login/log', [AccessController::class, 'getLoginLog']);
    Route::get('/apps/mail/log', [ServiceController::class, 'getMailLog']);


    Route::get('/apps/spr_event_status/list', [BtnController::class, 'getSprEventStatusList']);
    Route::get('/apps/spr_status/list', [BtnController::class, 'getSprStatusList'])->name('spr_status.list');
    Route::get('/apps/spr_status/list2', [BtnController::class, 'getSprStatusList2']);
    Route::get('/apps/spr_access_status/list', [BtnController::class, 'getSprAccStatusList'])->name('spr_accstatus.list');

    Route::get('/apps/spr_access/list', [BtnController::class, 'getSprAccessList'])->name('spr_access.list');

    Route::get('/apps/spr_type/list', [BtnController::class, 'getSprTypeList'])->name('spr_type.list');

    Route::get('/apps/spr_ages_adm/list', [ServiceController::class, 'getSprAgesListAdm']);
    Route::get('/apps/spr_event_status_adm/list', [ServiceController::class, 'getSprEventStatusListAdm']);
    Route::get('/apps/spr_action_types_adm/list', [ServiceController::class, 'getSprActionTypesListAdm']);
    Route::get('/apps/spr_action_formats_adm/list', [ServiceController::class, 'getSprActionFormatsListAdm']);

    Route::get('/apps/spr_participants_adm/list', [UserController::class, 'getSprParticipantsListAdm']);
    Route::get('/apps/spr_partners_adm/list', [UserController::class, 'getSprPartnersListAdm']);

    Route::get('/apps/spr_sex/list', [BtnController::class, 'getSprSexList'])->name('spr_sex.list');


    Route::get('/apps/spr_utype/list', [BtnController::class, 'getSpruTypeList'])->name('spr_utype.list');



    Route::get('/apps/spr_buttons', [BtnController::class, 'getBTN_table'])->name('spr_buttons');
    Route::get('/apps/spr_cols', [BtnController::class, 'getGuideCols'])->name('spr_cols');



    Route::get('/apps/users/confirmed', [UserController::class, 'getuserConfirmed']);
    Route::get('/apps/profile/get', [UserController::class, 'getuserProfile']);
    Route::post('/apps/profile/update', [UserController::class, 'updateuserProfile']);

    Route::get('/apps/users/list', [UserController::class, 'getUserList']);
    Route::get('/apps/users/listsel', [UserController::class, 'getUserListSel']);

    Route::get('/apps/users/Partilist', [UserController::class, 'getUserParticipant']);
    Route::get('/apps/users/Partnlist', [UserController::class, 'getUserPartner']);


    Route::get('/apps/spr_users/list', [UserController::class, 'getUserlistSpr']);

    Route::get('/apps/usertypes/list', [UserController::class, 'getUserTypes'])->name('usertypes.list');
    Route::post('/apps/usertypes/usertype', [UserController::class, 'storeUserTypes']);

    Route::post('/apps/event/store', [ServiceController::class, 'storeEvent']);
    Route::post('/apps/event/update', [ServiceController::class, 'updateEvent']);
    Route::get('/apps/event/listadm', [ServiceController::class, 'getEventlistadm']);
    Route::get('/apps/event/getreg', [ServiceController::class, 'getEventreg']);
    Route::get('/apps/event/listuser', [EventsController::class, 'getuserEventlist']);
    Route::get('/apps/event/listall', [EventsController::class, 'getEventlistall']);
    Route::get('/apps/event/listlike', [EventsController::class, 'getEventsLike']);

    Route::post('/apps/event/nullEvent', [EventsController::class, 'nullEvent']);
    Route::post('/apps/event/unpublishEvent', [EventsController::class, 'unpublishEvent']);
    Route::post('/apps/event/publishEvent', [EventsController::class, 'publishEvent']);


    Route::post('/apps/events/register', [EventsController::class, 'registertoEvent']);
    Route::post('/apps/events/unregister', [EventsController::class, 'unregistertoEvent']);
    Route::post('/apps/events/mark', [EventsController::class, 'starstoEvent']);



    Route::get('/apps/file/get', [FileController::class, 'getEventFile']);
    Route::post('/apps/file/store', [FileController::class, 'storeEventFile']);
    Route::post('/apps/file/delete', [FileController::class, 'deleteEventFile']);


    Route::post('/apps/usertypes/update', [UserController::class, 'UpdateUserTypes'])->name('usertypes.update');
    Route::post('/apps/usertypes/delete', [UserController::class, 'DeleteUserTypes']);

    Route::post('/apps/spractiontypes/update', [ServiceController::class, 'updateactiontypes']);
    Route::post('/apps/spractiontypes/add', [ServiceController::class, 'SpractiontypesAdd']);
    Route::post('/apps/sprages/add', [ServiceController::class, 'SpragesAdd']);
    Route::post('/apps/sprages/update', [ServiceController::class, 'updateages']);

    Route::post('/apps/spreventstatus/add', [ServiceController::class, 'SpreventstatusAdd']);
    Route::post('/apps/spreventstatus/update', [ServiceController::class, 'updateeventstatus']);

    Route::post('/apps/sprparticipants/add', [UserController::class, 'SprparticipantsAdd']);
    Route::post('/apps/sprparticipants/update', [UserController::class, 'updateparticipants']);

    Route::post('/apps/sprpartners/add', [UserController::class, 'SprpartnersAdd']);
    Route::post('/apps/sprpartners/update', [UserController::class, 'updatepartners']);

    Route::post('/apps/spractionformats/update', [ServiceController::class, 'updateactionformats']);
    Route::post('/apps/spractionformats/add', [ServiceController::class, 'SpractionformatsAdd']);
    
    
});

//маршруты в мидлваре для процесса тестирования
Route::group(['middleware' => JWTAuthenticate::class], function () {
});






Route::get('{any?}', function () {
    return view('application');
})->where('any', '.*');

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Password;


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


Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('/forgotpassword', function (Request $request) {


    $request->validate(['email' => 'required|email']);
 
     $status = Password::sendResetLink(
          $request->only('email')
      );

  
      return $status === Password::RESET_LINK_SENT
          ? response()->json([
              'message' => 'OK',
              'info' => ['email' =>  __($status),],
              
          ], 200)
  
          :  response()->json([
              'message' => 'Unauthorized',
              'errors' => ['email' =>   __($status),],
              
          ], 401);
  })->middleware('guest')->name('password.email');

  



    Route::group(['middleware' => 'auth:sanctum'], function() {
      Route::get('logout', [AuthController::class, 'logout']);
      Route::get('user', [AuthController::class, 'user']);
    });
});

/*
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/

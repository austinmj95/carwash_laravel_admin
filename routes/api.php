<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/demo', function (Request $request) {
    dd("hello");
});



Route::post('/login', [userController::class, 'register_login']);
Route::post('/otpVerify', [userController::class, 'otpVerify']);
Route::post('/resendOpt', [userController::class, 'resendOpt']);

// Route::middleware('token_check')->group(function () {
// Route::middleware('token_check')->group(function () {

Route::get('/get-data', [userController::class, 'getData']);
Route::post('/get-all-details', [userController::class, 'getAllDetails']);
Route::post('/car-details', [userController::class, 'addBooking']);
Route::post('/booking-cancel', [userController::class, 'bookingCancel']);
Route::post('/booking-reschedule', [userController::class, 'bookingReschedule']);
// });

Route::post('/availability', [userController::class, 'fetchAvailability']);
//card detail
Route::post('/saveCard', [userController::class, 'saveCard']);
Route::post('/deleteCard', [userController::class, 'deleteCard']);
Route::post('/getCard', [userController::class, 'getCard']);
Route::post('/setPrimaryCard', [userController::class, 'setPrimaryCard']);

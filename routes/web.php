<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', function () {
    return view('login');
});

Route::post('/signIn', [User::class, 'signIn']);
Route::any('/signOut', [User::class, 'signOut']);

Route::group(['middleware' => 'Admin'], function () {
    Route::get('/users', [User::class, 'users']);
    Route::get('/user-detail', [User::class, 'userDetail']);
    Route::get('/card-detail', [User::class, 'cardDetail']);
    Route::get('/car-detail', [User::class, 'carDetail']);
    Route::get('/car-detail-page', [User::class, 'carDetailPage']);
    Route::get('/reset-Password', [User::class, 'resetPassword']);
    Route::post('/updatePassword', [User::class, 'updatePassword']);

    /*******************************************************
     * USERS PAGE ROUTES
     */
    Route::prefix('users')->group(function () {
        Route::post('/ban', [User::class, 'ban'])->name('users.ban');
    });


    /*******************************************************
     * ORDERS PAGE ROUTES
     */
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/delete', [OrderController::class, 'delete'])->name('orders.delete');
        Route::post('/refund', [OrderController::class, 'refund'])->name('orders.refund');
    });
});
Route::get('/demo', function (Request $request) {
    dd("hello");
})->middleware('auth');
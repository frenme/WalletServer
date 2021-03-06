<?php

use Illuminate\Http\Request;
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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('auth')->group(function () {
//    Route::post('/send-phone', 'App\Http\Controllers\AuthController@sendPhone');
//    Route::post('/send-email', 'App\Http\Controllers\AuthController@sendEmail');
//    Route::post('/confirm-phone', 'App\Http\Controllers\AuthController@confirmPhone');
//    Route::post('/confirm-email', 'App\Http\Controllers\AuthController@confirmEmail');
    Route::post('/get-code', 'App\Http\Controllers\AuthController@getCode');
    Route::post('/confirm-code', 'App\Http\Controllers\AuthController@confirmCode');
    Route::post('/check', 'App\Http\Controllers\AuthController@checkUser');
});


Route::get('initial', 'App\Http\Controllers\InitialController@getInitialData');


Route::prefix('currency')->group(function () {
    Route::get('/get', 'App\Http\Controllers\InitialController@getCurrency');
    Route::get('/update', 'App\Http\Controllers\InitialController@updateCurrency');
});


//USER
Route::prefix('users')->group(function () {
    Route::get('/{user_id}', 'App\Http\Controllers\HomeController@getUser');
    Route::put('/{user_id}/firebase', 'App\Http\Controllers\InitialController@updateFirebaseToken');
});


//HOME
Route::prefix('home')->group(function () {
    Route::post('/send-money', 'App\Http\Controllers\WithdrawController@sendMoney');
    Route::get('/info-currency', 'App\Http\Controllers\HomeController@getDetailCurrencyInfo');
});


//TRANSACTIONS
Route::prefix('transactions')->group(function () {
    Route::get('/', 'App\Http\Controllers\TransactionsController@getTransactions');
    Route::get('/paginate', 'App\Http\Controllers\TransactionsController@paginateTransactions');
    Route::get('/{transaction_id}', 'App\Http\Controllers\TransactionsController@getTransaction');
});


//PROFILE
Route::prefix('profile')->group(function () {
    Route::put('/update-phone', 'App\Http\Controllers\ProfileController@updatePhone');
    Route::put('/update-email', 'App\Http\Controllers\ProfileController@updateEmail');
    Route::put('/update-names', 'App\Http\Controllers\ProfileController@updateNames');
});


//PARTNERS
Route::prefix('partners')->group(function () {
    Route::get('/', 'App\Http\Controllers\PartnersController@getPartnerStatistics');
    Route::get('/profits/paginate', 'App\Http\Controllers\PartnersController@paginateTransactions');
});


//SUPPORT
Route::prefix('support')->group(function () {
    Route::get('/tickets', 'App\Http\Controllers\SupportController@getTickets');
    Route::post('/tickets', 'App\Http\Controllers\SupportController@createTicket');
    Route::post('/tickets/{ticket_id}/messages', 'App\Http\Controllers\SupportController@createMessage');
    Route::put('/tickets/{ticket_id}', 'App\Http\Controllers\SupportController@closeTicket');
});


//SETTINGS
Route::prefix('settings')->group(function () {
    Route::put('/', 'App\Http\Controllers\SettingsController@updateSettings');
    Route::get('/auth-history', 'App\Http\Controllers\SettingsController@getAuthHistory');
});


//NOTIFICATIONS
Route::prefix('notifications')->group(function () {
    Route::get('/', 'App\Http\Controllers\NotificationsController@getNotifications');
    Route::put('/{notification_id}', 'App\Http\Controllers\NotificationsController@updateNotification');
});


//CALLBACKS
Route::prefix('wallet/callback')->group(function (){
    Route::post('/eth', 'App\Http\Controllers\RequestsController@callbackEth')->name('callback-eth');
});



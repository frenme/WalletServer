<?php

use Illuminate\Support\Facades\Route;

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


Route::get('/', "App\Http\Controllers\Controller@getIndexView")->name('index');

Route::get('/about', "App\Http\Controllers\Controller@getAboutView")->name('about');

Route::get('/contacts', "App\Http\Controllers\Controller@getContactsView")->name('contacts');

Route::get('/docs', "App\Http\Controllers\Controller@getDocsView")->name('docs');

Route::get('/earn', "App\Http\Controllers\Controller@getEarnView")->name('earn');

Route::get('/jobs', "App\Http\Controllers\Controller@getJobsView")->name('jobs');

Route::get('/blog', "App\Http\Controllers\Controller@getBlogView")->name('blog');

Route::get('/enterprise', "App\Http\Controllers\Controller@getEnterpriseView")->name('enterprise');

Route::get('/partners', "App\Http\Controllers\Controller@getMainPartnersView")->name('partners');

Route::get('/advertisers', "App\Http\Controllers\Controller@getAdvertisersView")->name('advertisers');

Route::get('/features', "App\Http\Controllers\Controller@getFeaturesView")->name('features');

Route::get('/faq', "App\Http\Controllers\Controller@getFaqView")->name('faq');

Route::post('/send-question', "App\Http\Controllers\SupportController@sendQuestion")->name('send-question');



Route::get('/login', 'App\Http\Controllers\AuthController@getLoginView')->name('login');
Route::get('/logout', 'App\Http\Controllers\AuthController@logout')->name('logout');


//AUTH
Route::prefix('auth')->group(function () {
    Route::post('/get-code', 'App\Http\Controllers\AuthController@getCode')->name('get-code');
    Route::post('/confirm-code', 'App\Http\Controllers\AuthController@confirmCode')->name('confirm-code');
    Route::post('/confirm-2fa', 'App\Http\Controllers\AuthController@confirm2FA')->name('confirm-2fa');
});


//CONFIRM PENDING TRANSACTION
Route::get('/confirmation', 'App\Http\Controllers\WithdrawController@confirmPendingWithdraw');

Route::group(['middleware' => 'auth'], function () {
    //DASHBOARD
    Route::get('/wallet', 'App\Http\Controllers\HomeController@getDashboardView')->name('wallet');


    //HOME
    Route::prefix('wallet/home')->group(function () {
        Route::get('/view', 'App\Http\Controllers\HomeController@getHomeView')->name('home-view');
        Route::post('/send-money', 'App\Http\Controllers\WithdrawController@sendMoney')->name('send-money');
        Route::post('/create-pin', 'App\Http\Controllers\HomeController@createPinCode')->name('create-pin-code');
        Route::post('/check-pin', 'App\Http\Controllers\HomeController@checkPinCode')->name('check-pin-code');
        Route::put('/update-home-switch', 'App\Http\Controllers\HomeController@updateHomeSwitch')->name('update-home-switch');
    });


    //PROFILE
    Route::prefix('wallet/profile')->group(function () {
        Route::get('/view', 'App\Http\Controllers\ProfileController@getProfileView')->name('profile-view');
        Route::put('/update-phone', 'App\Http\Controllers\ProfileController@updatePhone')->name('update-phone-profile');
        Route::put('/update-email', 'App\Http\Controllers\ProfileController@updateEmail')->name('update-email-profile');
        Route::put('/update-names', 'App\Http\Controllers\ProfileController@updateNames')->name('update-names-profile');
        Route::put('/update-telegram', 'App\Http\Controllers\ProfileController@updateTelegram')->name('update-telegram-profile');
        Route::get('/google-auth', 'App\Http\Controllers\ProfileController@googleAuth')->name('google-auth');
        Route::get('/google-callback', 'App\Http\Controllers\ProfileController@handleGoogleCallback');
        Route::get('/facebook-auth', 'App\Http\Controllers\ProfileController@facebookAuth')->name('facebook-auth');
        Route::get('/facebook-callback', 'App\Http\Controllers\ProfileController@handleFacebookCallback');
    });


    //TRANSACTIONS
    Route::prefix('wallet/transactions')->group(function () {
        Route::get('/view', 'App\Http\Controllers\TransactionsController@getTransactionsView')->name('transactions-view');
        Route::get('/{transaction_id}/view', 'App\Http\Controllers\TransactionsController@getDetailTransactionView')->name('detail-transaction-view');
        Route::get('/', 'App\Http\Controllers\TransactionsController@getTransactions')->name('transactions');
        Route::get('/paginate', 'App\Http\Controllers\TransactionsController@paginateTransactions')->name('transactions-paginate');
        Route::get('/{transaction_id}', 'App\Http\Controllers\TransactionsController@getTransaction');
    });


    //IDENTIFICATION
    Route::prefix('wallet/identification')->group(function () {
        Route::get('/view', 'App\Http\Controllers\IdentificationController@getIdentificationView')->name('identification-view');
        Route::post('/reviewed', 'App\Http\Controllers\IdentificationController@passReviewedStatus')->name('pass-reviewed-status');
        Route::post('/identified', 'App\Http\Controllers\IdentificationController@passIdentifiedStatus')->name('pass-identified-status');
        Route::get('/check', 'App\Http\Controllers\IdentificationController@checkIdentificationRequest');
    });


    //PARTNERS
    Route::prefix('wallet/partners')->group(function () {
        Route::get('/view', 'App\Http\Controllers\PartnersController@getPartnersView')->name('partners-view');
    });


    //AIRDROP
    Route::prefix('wallet/airdrop')->group(function () {
        Route::get('/view', 'App\Http\Controllers\AirdropController@getAirdropView')->name('airdrop-view');
    });


    //SUPPORT
    Route::prefix('wallet/support')->group(function () {
        Route::get('/view', 'App\Http\Controllers\SupportController@getSupportView')->name('support-view');
        Route::get('/tickets/{ticket_id}/view', 'App\Http\Controllers\SupportController@getTicketView')->name('ticket-view');
        Route::post('/tickets', 'App\Http\Controllers\SupportController@createTicket')->name('create-ticket');
        Route::post('/tickets/{ticket_id}/messages', 'App\Http\Controllers\SupportController@createMessage')->name('create-message');
        Route::put('/tickets/{ticket_id}', 'App\Http\Controllers\SupportController@closeTicket')->name('close-ticket');
    });


    //SETTINGS
    Route::prefix('wallet/settings')->group(function () {
        Route::get('/view', 'App\Http\Controllers\SettingsController@getSettingsView')->name('settings-view');
        Route::get('/auth-history', 'App\Http\Controllers\SettingsController@getAuthHistoryView')->name('auth-history-view');
        Route::put('/', 'App\Http\Controllers\SettingsController@updateSettings')->name('update-settings');
    });


    //NOTIFICATIONS
    Route::prefix('wallet/notifications')->group(function () {
        Route::get('/', 'App\Http\Controllers\NotificationsController@getNotifications')->name('get-notifications');
        Route::put('/{notification_id}', 'App\Http\Controllers\NotificationsController@updateNotification')->name('update-notifications');
    });
});



Route::get('/test', 'App\Http\Controllers\HomeController@test');



//ADMIN
Route::prefix('admin-17037868')->group(function () {
    Route::get('/', 'App\Http\Controllers\AdminController@getAdminView')->name('admin');

    Route::get('/users', 'App\Http\Controllers\AdminController@getUser')->name('admin-get-user');
    Route::put('/users', 'App\Http\Controllers\AdminController@updateUser')->name('admin-put-user');

    Route::get('/wallets', 'App\Http\Controllers\AdminController@getWallet')->name('admin-get-wallet');
    Route::put('/wallets', 'App\Http\Controllers\AdminController@updateWallet')->name('admin-put-wallet');

    Route::post('/transactions', 'App\Http\Controllers\AdminController@createTransaction')->name('admin-create-transaction');
    Route::get('/transactions', 'App\Http\Controllers\AdminController@getTransactions')->name('admin-get-transactions');
    Route::delete('/transactions', 'App\Http\Controllers\AdminController@deleteTransaction')->name('admin-delete-transaction');

    Route::post('/notifications', 'App\Http\Controllers\AdminController@createNotification')->name('admin-create-notification');

    Route::post('/support/tickets/{ticket_id}/messages', 'App\Http\Controllers\AdminController@createMessage');
    Route::get('/support/tickets/{ticket_id}/messages', 'App\Http\Controllers\AdminController@getTicketView');
    Route::put('/support/tickets/{ticket_id}', 'App\Http\Controllers\AdminController@closeTicket');

    Route::get('/identifications/{identification_id}', 'App\Http\Controllers\AdminController@getIdentification');
    Route::put('/identifications/{identification_id}', 'App\Http\Controllers\AdminController@updateIdentification');

    Route::get('/auth-history/{user_id}', 'App\Http\Controllers\AdminController@getAuthHistoryView');

    Route::delete('/callbacks/{callback_id}', 'App\Http\Controllers\AdminController@deleteCallback');
});

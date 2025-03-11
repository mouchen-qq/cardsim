<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', 'api\UserController@register');
Route::post('/access', 'api\UserController@access');
Route::post('/forget-password', 'api\UserController@forgetPassword')->name('password.email');

Route::post('/login/google', 'SocialiteLoginController@api_google_login');

//catgeories
Route::get('/categories', 'api\CategoryController@index');

//companies
Route::get('/companies', 'api\CompanyController@index');

Route::post('/enter-google-code', 'api\UserController@submitGoogleVerify')->middleware(['auth:sanctum']);

Route::get('/settings', 'api\SettingController@index');
Route::middleware(['auth:sanctum','api.g2fa'])->group(function () {
    Route::get('/me', 'api\UserController@me');
    Route::post('/logout', 'api\UserController@logout');
    Route::post('/delete-account', 'api\UserController@softDelete')->name('softDelete');
    Route::get('/notifications', 'api\UserController@notifications');
    Route::post('/enable-2fa-google', 'api\UserController@enable2FASecret');
    Route::post('/update-device-token', 'api\UserController@updateDeviceToken');
    Route::post('/update-user-info', 'api\UserController@updateUserInfo');
    Route::post('/update-user-password', 'api\UserController@updatePassword');

    //user log
    Route::get('/user-logs', 'api\UserController@user_logs');
    Route::get('/distributors', 'api\UserController@distributors');
    
    //products
    Route::get('/products/{companyId}', 'api\ProductController@index');

    //orders
    Route::post('/orders/create', 'api\OrderController@create');
    Route::post('/orders/check-field', 'api\OrderController@check_field');
    Route::get('/orders', 'api\OrderController@index');

    //invoices
    
    Route::get('/payment-methods', 'api\InvoiceController@payment_methods');
    Route::get('/currencies', 'api\InvoiceController@currencies');
    Route::get('/transactions', 'api\InvoiceController@index');
    Route::post('/new-transaction', 'api\InvoiceController@submit_transaction');
    Route::post('/voucher-charge', 'api\InvoiceController@voucher_charge');

    Route::prefix('dist')->middleware(['api.dist'])->group(function () {
        //clients
        Route::get('/clients', 'api\dist\CustomersController@index');
        Route::post('/clients/create', 'api\dist\CustomersController@create');
        Route::post('/clients/update', 'api\dist\CustomersController@update');
        //clients orders
        Route::get('/client-orders', 'api\dist\CustomersController@customer_orders');

        //withdraws
        Route::get('/withdraws', 'api\dist\WithdrawController@index');
        Route::post('/withdraws/new', 'api\dist\WithdrawController@create');

        //vouchers
        Route::get('/vouchers', 'api\dist\VoucherController@index');
        Route::post('/vouchers/new', 'api\dist\VoucherController@create');

    });

    //settings
});
//Info apis
Route::get('/levels-info', 'api\SettingController@levels_info');
Route::get('/custom-page/{slug}', 'api\SettingController@get_page');

//SIMPLE API 

Route::middleware('api.token')->group(function(){
    Route::get('/balance', 'api\ApiController@balance')->name('check_api');
    Route::get('/products', 'api\ApiController@products')->name('products');
    Route::post('/create-order', 'api\ApiController@create_order')->name('create_order');
    Route::get('/order-details', 'api\ApiController@order_details')->name('order_details');
    Route::get('/check-player', 'api\ApiController@check_player')->name('check_player');
});
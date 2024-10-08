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



Route::get('/login/google', 'SocialiteLoginController@api_google_login');
Route::get('/googlecallback', 'SocialiteLoginController@api_google_login_Callback');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/me', 'api\UserController@me');
    Route::post('/logout', 'api\UserController@logout');

    //catgeories
    Route::get('/categories', 'api\CategoryController@index');

    //companies
    Route::get('/companies', 'api\CompanyController@index');

    //products
    Route::get('/products/{companyId}', 'api\ProductController@index');

    //orders
    Route::post('/orders/create', 'api\OrderController@create');
    Route::post('/orders/check-field', 'api\OrderController@check_field');
    Route::get('/orders', 'api\OrderController@index');

    //settings
    Route::get('/settings', 'api\SettingController@index');
});


//SIMPLE API 

Route::middleware('api.token')->group(function(){
    Route::get('/balance', 'api\ApiController@balance')->name('check_api');
    Route::get('/products', 'api\ApiController@products')->name('products');
    Route::post('/create-order', 'api\ApiController@create_order')->name('create_order');
    Route::get('/order-details', 'api\ApiController@order_details')->name('order_details');
    Route::get('/check-player', 'api\ApiController@check_player')->name('check_player');
});
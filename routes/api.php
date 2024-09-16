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
Route::post('/forget-password', 'Api\UserController@forgetPassword')->name('password.email');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/me', 'Api\UserController@me');
    Route::post('/logout', 'Api\UserController@logout');

    //catgeories
    Route::get('/categories', 'Api\CategoryController@index');

    //companies
    Route::get('/companies', 'Api\CompanyController@index');

    //products
    Route::get('/products/{companyId}', 'Api\ProductController@index');

    //orders
    Route::get('/orders', 'Api\OrderController@index');


});


//SIMPLE API

Route::middleware('api.token')->group(function(){
    Route::get('/balance', 'api\ApiController@balance')->name('check_api');
    Route::get('/products', 'api\ApiController@products')->name('products');
    Route::post('/create-order', 'api\ApiController@create_order')->name('create_order');
    Route::get('/order-details', 'api\ApiController@order_details')->name('order_details');
    Route::get('/check-player', 'api\ApiController@check_player')->name('check_player');
});
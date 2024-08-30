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


Route::middleware('api.token')->group(function(){
    Route::get('/balance', 'api\ApiController@balance')->name('check_api');
    Route::get('/products', 'api\ApiController@products')->name('products');
    Route::post('/create-order', 'api\ApiController@create_order')->name('create_order');
    Route::get('/order-details', 'api\ApiController@order_details')->name('order_details');
    Route::get('/check-player', 'api\ApiController@check_player')->name('check_player');
});
<?php 

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//HOME PAGE
Route::get('/', function () {
    if (request()->getHost() == 'cardsim.net') {
        return view('public.home');
    }
    return redirect()->route('login');
});


Route::post('ajax-user-delete-cockies', 'HomeController@user_delete_cockies')->name('user_delete_cockies');
Route::post('ajax-login-biometric', 'HomeController@ajax_login_by_biometric')->name('ajax_login_by_biometric');

//auth
Auth::routes(['verify' => true]);

//2fa

Route::middleware(['auth'])->group(function () {
    Route::get('2fa', 'TwoFAController@index')->name('2fa.index');
    Route::post('2fa', 'TwoFAController@store')->name('2fa.post');
    Route::get('2fa/reset', 'TwoFAController@resend')->name('2fa.resend');
    Route::get('google-authenticator', 'TwoFAController@googleTwo')->name('google.2fa');
    Route::post('google-authenticator-check', 'TwoFAController@google2fastore')->name('google.check');
    Route::post('ajax-google-check-by-biometric', 'TwoFAController@ajax_google_check_by_biometric')->name('ajax_google_check_by_biometric');
});    
//Google login 
Route::post('login/onetap', 'SocialiteLoginController@one_tap_google')->name('logins.post');
Route::get('/login/google', 'SocialiteLoginController@redirectToProvider')->name('login_provider');
Route::get('/googlecallback', 'SocialiteLoginController@handleProviderCallback');
//------ admin -------------

Route::prefix('admin')->middleware(['isAdmin','last.seen','status','2fa','G2fa'])->name('admin.')->group(function () {
    Route::get('/', 'admin\DashboardController@index')->name('home');
    Route::post('/charts', 'admin\DashboardController@charts')->name('charts');
    //notes
    Route::get('/users/last-logins', 'admin\UserController@users_last_login')->name('users_last_login');
    Route::get('/users/inactive-users', 'admin\UserController@users_inactive')->name('users_inactive');
    Route::post('/destmage/{id}', 'admin\UserController@destmage')->name('destmage');
    Route::resource('/users', 'admin\UserController');
    Route::resource('/black-user', 'admin\BlackuserController');
    
    Route::post('/notes-actions', 'admin\NotesController@actions')->name('notes_actions');
    Route::resource('/notes', 'admin\NotesController');
    //distributor
    Route::resource('/distributor', 'admin\DistController');
    //admins
    
    Route::post('items-sorts', 'admin\AdminController@sort_items')->name('sort_items');
    Route::post('/change-status', 'admin\AdminController@change_data_status')->name('change_data_status');
    Route::resource('/admins', 'admin\AdminController');
    //companies
    Route::resource('/companies', 'admin\CompanyController');
    //PRODUCTS ROUTES 
    Route::post('products/get-number-products', 'admin\ProductsController@GetNumberProducts')->name('get_number_products');
    Route::post('products/get-api-products', 'admin\ProductsController@GetApiProducts')->name('get_api_products');
    Route::post('/change-visibility', 'admin\ProductsController@change_data_visibility')->name('change_data_visibility');
    Route::post('/edit-product-price', 'admin\ProductsController@product_edit_custom_price')->name('product_edit_custom_price');
    Route::get('/products/custom-prices', 'admin\ProductsController@custom_prices')->name('custom_prices');
    Route::get('products/synclogs', 'admin\ProductsController@product_synclogs')->name('product_synclogs');
    Route::post('products/api-sync', 'admin\ProductsController@product_sync_api')->name('product_sync_api');
    Route::resource('/products', 'admin\ProductsController');
     //ORDER ROUTES
     
    Route::post('/orders-resend-api', 'admin\OrdersController@orders_resend_to_api')->name('orders_resend_to_api');
    Route::post('/complete-orders', 'admin\OrdersController@complete_order_checkbox')->name('complete_order_checkbox');
    Route::post('/reject-orders', 'admin\OrdersController@reject_order_checkbox')->name('reject_order_checkbox');
    Route::post('/complete-order', 'admin\OrdersController@complete')->name('complete_order');
    Route::post('/reject-order', 'admin\OrdersController@reject')->name('reject_order');
    Route::get('/orders/{value}', 'admin\OrdersController@orders_others')->name('orders_others');
    Route::get('/orders-details/{value}', 'admin\OrdersController@order_details')->name('order_details');
    Route::post('/orders-search', 'admin\OrdersController@orders_search')->name('orders_search');
    Route::post('/orders-setting', 'admin\OrdersController@orders_setting')->name('orders_setting');
    Route::post('/orders-excel', 'admin\OrdersController@order_excel_export')->name('order_excel_export');
    Route::resource('/orders', 'admin\OrdersController');
    //Payments Invoices ROUTES
    Route::resource('/payments', 'admin\PaymentController');
    Route::get('/recharge-request', 'admin\PaymentController@request')->name('recharge_request');
    Route::post('/complete-transaction', 'admin\PaymentController@complete')->name('complete_transaction');
    Route::post('/reject-transaction', 'admin\PaymentController@reject')->name('reject_transaction');
    //Charges
    Route::resource('/charge', 'admin\ChargeController');
    //VOUCHERS
    Route::get('/vouchers/sold', 'admin\VouchersController@sold')->name('sold_vouchers');
    Route::get('/vouchers/new', 'admin\VouchersController@new')->name('new_vouchers');
    Route::get('/vouchers/purshased', 'admin\VouchersController@purshased')->name('purshased_vouchers');
    Route::resource('/vouchers', 'admin\VouchersController');
    //Products DAtA
    Route::get('/productsdata/create/{id}', 'admin\CardsController@upload')->name('productsdata_upload');
    Route::post('/productsdata/excelupload', 'admin\CardsController@excel_upload')->name('productsdata_excelupload');
    Route::resource('/productsdata', 'admin\CardsController');
    //USERSLOGS
    Route::resource('/userslogs', 'admin\UserslogsController');
    //WITHRAWALS
    Route::post('/complete-withdrawal', 'admin\WithdrawalsController@complete')->name('complete_withdrawal');
    Route::post('/reject-withdrawal', 'admin\WithdrawalsController@reject')->name('reject_withdrawal');
    Route::resource('/withdrawals', 'admin\WithdrawalsController');
    //Pages
    Route::resource('/pages', 'admin\PagesController');
    //Cities
    Route::resource('/cities', 'admin\CitiesController');
    //currency
    Route::resource('/currency', 'admin\CurrencyController');
    //alerts
    Route::resource('/alerts', 'admin\AlertsController');
    //Sliders 
    Route::post('/slider-sortby', 'admin\SliderController@slider_sortby')->name('slider_sortby');
    Route::post('/textsliders-sortby', 'admin\SliderController@textsliders_sortby')->name('textsliders_sortby');
    Route::post('/text-sliders', 'admin\SliderController@text_sliders_store')->name('text_sliders_store');
    Route::delete('/text-sliders-destroy/{id}', 'admin\SliderController@textslider_destroy')->name('textslider_destroy');
    Route::resource('/sliders', 'admin\SliderController');
     //levels
    Route::resource('/levels', 'admin\LevelsController');
    //categories Routes
    Route::resource('/categories', 'admin\CategoryController');
    //SETTINGS
    Route::post('/settings/settings-biometric', 'admin\SettingsController@settings_biometric')->name('settings_biometric');
    Route::post('/settings/bot-pubg', 'admin\SettingsController@bot_pubg_setting')->name('bot_pubg_setting');
    Route::post('/settings/info', 'admin\SettingsController@admin_info')->name('admin_info');
    Route::post('/settings/verify-google-two', 'admin\SettingsController@verify_google_two')->name('verify_google_two');
    Route::post('/settings/uploadlogo', 'admin\SettingsController@uploadlogo')->name('upload_logo');
    Route::delete('/settings/destroylogo/{id}', 'admin\SettingsController@destroylogo')->name('destroy_logo');
    Route::post('/settings/sortby', 'admin\SettingsController@settings_sortby')->name('settings_sortby');
    Route::resource('/settings', 'admin\SettingsController');
    Route::resource('/permissions', 'admin\PermissionsController');
    
    //delete
    Route::resource('/smmproviders', 'admin\SmmproviderController');
    Route::resource('/a2zproviders', 'admin\A2zproviderController');
    Route::get('/apis-sync-logs', 'admin\CustomapisController@apis_sync_logs')->name('apis_sync_logs');
    Route::resource('/custom-apis', 'admin\CustomapisController');

     //apis
     Route::post('apis-providers/change-provider-log-status', 'admin\ApiProviderController@change_provider_log_status')->name('change_provider_log_status');
     Route::post('/apis-providers/balance', 'admin\ApiProviderController@getBalance')->name('api_provider_balance');
     Route::get('/apis-providers/logs', 'admin\ApiProviderController@logs')->name('apis_providers_logs');  
     Route::get('/apis-providers/cron-job-logs', 'admin\ApiProviderController@apis_cron_job_logs')->name('apis_cron_job_logs');
     Route::resource('/apis-providers', 'admin\ApiProviderController');

});    

//------ users -------------

Route::prefix('panel')->middleware(['isUser','2fa','verified','last.seen','status','G2fa'])->name('user.')->group(function () {
    Route::get('/', 'user\DashboardController@index')->name('home');
    Route::post('/read-alert', 'user\DashboardController@read_alert')->name('read_alert');
    Route::post('/mark-as-read', 'user\DashboardController@make_all_read')->name('make_all_read');
    Route::get('/notifications', 'user\DashboardController@notifications')->name('notifications');
    Route::get('/category-{slug}', 'user\DashboardController@GetCategoryProducts')->name('category');
    Route::post('/get-products', 'user\DashboardController@GetProducts')->name('get_products');
    Route::post('/search-company', 'user\DashboardController@search_companies')->name('search_companies');
    Route::post('/search-player', 'user\DashboardController@search_for_player')->name('search_for_player');
    //orders
    Route::post('/order-details', 'user\OrdersController@order_details')->name('order_details');
    Route::post('/orders-search', 'user\OrdersController@orders_search')->name('orders_search');
    Route::resource('/orders', 'user\OrdersController');
    Route::post('/payment-method', 'user\invoicesController@payment_details')->name('get_payment_details');
    Route::post('/invoice-details', 'user\invoicesController@invoice_details')->name('invoice_details');
    Route::post('/check-card', 'user\invoicesController@check_card')->name('check_card');
    
    Route::post('/calc-amountfee', 'user\invoicesController@calc_amount')->name('calc_amount');
    Route::post('/invoices-search', 'user\invoicesController@invoices_search')->name('invoices_search');
    Route::resource('/invoices', 'user\invoicesController');
    Route::get('/transactions', 'user\invoicesController@transactions')->name('transactions');
    Route::post('/verify-google-two', 'user\SettingController@verify_google_two')->name('verify_google_two');
    
    Route::post('/settings/settings-biometric', 'user\SettingController@settings_biometric')->name('settings_biometric');
    Route::post('/change-password', 'user\SettingController@change_password')->name('change_password');
    Route::post('/profile-image', 'user\SettingController@profile_image')->name('profile_image');
    Route::delete('/destory-profile-image', 'user\SettingController@destroy_profile_image')->name('destroy_profile_image');
    Route::post('/destmage', 'user\SettingController@destmage')->name('destmage');
    Route::resource('/settings', 'user\SettingController');
    Route::get('/our-distrubitors', 'user\UserController@distributors')->name('distributors');
    Route::get('/support', 'user\DashboardController@support')->name('support');

    // Distributor
    Route::name('dist.')->middleware(['isDist'])->group(function () {
        Route::get('/operations', 'dist\ProfitsController@operations')->name('operations');
        Route::resource('/profits', 'dist\ProfitsController');
        Route::resource('/vouchers', 'dist\VouchersController');
        Route::resource('/customers', 'dist\CustomersController');
    });
    Route::get('set-currency/{value}', 'user\DashboardController@set_currency')->name('set_currency');

});  

//--------- upload images
Route::resource('/upload', 'UploadController');

//--------- pages

Route::get('/{slug}', 'HomeController@site_pages')->name('pages');


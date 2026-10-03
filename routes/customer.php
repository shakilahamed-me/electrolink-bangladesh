<?php

use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\LoginController;
use App\Http\Controllers\Customer\ProductRattingController;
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

// for customers routes start

Route::get('checkout-login',[LoginController::class,'checkoutLogin'])->name('checkout.login');

Route::post('checkout-loggedin',[LoginController::class,'checkoutLoggedin'])->name('checkout.loggedin');

Route::get('login',[LoginController::class,'loginPage'])->name('customer.loginPage');

Route::post('loggedin',[LoginController::class,'loginAction'])->name('customer.loginAction');

Route::get('register',[LoginController::class,'registerPage'])->name('customer.registerPage');

Route::post('registered',[LoginController::class,'registered'])->name('customer.registered');

Route::get('forget',[LoginController::class,'forgetForm'])->name('customer.forgetForm');

Route::post('forget',[LoginController::class,'forget'])->name('customer.forget');

Route::get('reset-password/otp',[LoginController::class,'otpForm'])->name('customer.forget.otpForm');

Route::get('reset-password/{token}', [LoginController::class, 'showResetPasswordForm'])->name('customer.reset.password.get');

Route::post('reset-password', [LoginController::class, 'submitResetPasswordForm'])->name('customer.reset.password.post');

Route::post('reset-password/otp', [LoginController::class, 'submitResetPasswordOtp'])->name('customer.reset.password.otp');

Route::group(['as'=>'customer.','middleware'=>'CustomerAuth'],function(){

    Route::get('dashboard',[DashboardController::class,'dashboard'])->name('dashboard');

    Route::get('my/orders',[DashboardController::class,'customerOrderList'])->name('orders');

    Route::get('logout',[LoginController::class,'logout'])->name('logout');

    Route::post('store-new-address',[DashboardController::class,'storeNewAddress'])->name('storeNewAddress');

    Route::get('{order_no}/invoice-print',[DashboardController::class,'invoicePrint'])->name('invoicePrint');
    Route::get('{order_no}/challan-print',[DashboardController::class,'challanPrint'])->name('challanPrint');

    // product review start
    Route::post('product/review', [ProductRattingController::class, 'store'])->name('review');
    // product review end

    Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
        Route::get('/', [DashboardController::class, 'profileDetails'])->name('details');
        Route::post('/update', [DashboardController::class, 'updateProfile'])->name('update');
        Route::post('/update/avatar', [DashboardController::class, 'updateAvatar'])->name('update.avatar');
        Route::get('/update/change-password', [DashboardController::class, 'changePassword'])->name('change.password');
        Route::post('/update/change-password', [DashboardController::class, 'changePasswordUpdate'])->name('change.password.update');

    });

});
// for customers end



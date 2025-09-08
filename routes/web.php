<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Mail;



// Guest routes remain the same
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showMainPageGuest'])->name('mainPageGuest');
    Route::get('/login_reg',  [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/my_login', [AuthController::class, 'login'])->name('my_login');

    Route::get('/reg_user',  [AuthController::class, 'showRegisterUserForm'])->name('register_user');

    Route::get('/reg_vendor',  [AuthController::class, 'showRegisterVendorForm'])->name('register_vendor');

    Route::get('/register',  [AuthController::class, 'showRegisterForm'])->name('register');

    Route::post('/user_reg', [AuthController::class, 'register'])->name('user_reg');

    Route::post('/vendor_reg', [AuthController::class, 'register'])->name('vendor_reg');


    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');

    // إرسال رابط إعادة تعيين كلمة المرور
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    //  فتح صفحة إعادة تعيين كلمة المرور بواسطة الرابط من بريد المستخدم الذي يريد تغيير كلمة مرور حسابه
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    // تنفيذ إعادة تعيين كلمة المرور
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
        ->name('password.update');

});


// It's also good practice to have a separate logout for each guard
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Protect USER and ADMIN routes with the default 'auth' middleware
Route::middleware(['auth:web'])->group(function () {
    Route::get('/mainPageUser', [AuthController::class, 'showMainPageUser'])->name('mainPageUser');
    Route::get('/mainPageAdmin', [AuthController::class, 'showMainPageAdmin'])->name('mainPageAdmin');
});


// Protect VENDOR routes with the 'auth:vendor' middleware
Route::middleware(['auth:vendor'])->group(function () {

Route::get('/home', [AuthController::class, 'showMainPageVendor'])->name('home');

});



Route::get('/test-email', function () {
    Mail::raw('This is a test email.', function ($message) {
        $message->to('agaaasa761@gmail.com')
            ->subject('Test Email');
    });
    return 'Email sent!';
});
Route::resource('profile', ProfileController::class)->middleware('auth');
// Route::get('/test-login/{type}', function($type) {
//     // الكود كما هو للـ admin, user, vendor
// });



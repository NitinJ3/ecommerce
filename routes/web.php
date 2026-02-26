<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;




//routes for reset password
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');



//welcome page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');



Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');
Route::post('/userRegister', [UserController::class, 'registerUser'])->name('user.register');
Route::get('/dashboard', [ProductController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

Route::post('/userLogin', [UserController::class, 'userLogin'])->name('user.login');
Route::post('/userLogout', [UserController::class, 'userLogout'])->name('user.logout');
Route::get('/product/{product}', [ProductController::class, 'show'])->middleware('auth')->name('product');
Route::post('/addToCart/{product}', [CartController::class, 'addToCart'])->middleware('auth')->name('addToCart');

Route::get('/filter', [ProductController::class, 'filter'])->middleware('auth')->name('filter');

Route::get('/cart', [CartController::class, 'getCart'])->middleware('auth')->name('cart');

Route::delete('/editcart{product_id}', [CartController::class, 'destroy'])->name('editcart');
Route::post('/editcart', [OrderController::class, 'placeOrder'])->name('placeorder');

Route::get('/order_history',[OrderController::class, 'history'])->name('user.order_history');
Route::post('/order_cancel',[OrderController::class, 'remove'])->name('order_cancel');

Route::view('/admin_login', 'admin.login')->name('admin_login_page');
Route::post('/admin_login', [UserController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin/logout',[AdminController::class,'adminLogout'])->name('admin.logout');

Route::middleware(['auth', 'admin'])->group(function () {


    Route::delete('/admin_delete', [ProductController::class, 'productDelete'])
        ->name('admin.delete');
    Route::post('/admin_add', [ProductController::class, 'addProduct'])
        ->name('admin.add');
        
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/data', [AdminController::class, 'productsData'])->name('products.data');
    Route::get('/admin/users/data',[AdminController::class, 'usersData'])->name('users.data');
});

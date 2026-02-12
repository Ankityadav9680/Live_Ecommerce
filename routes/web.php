<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\RegisterController; // ✅ FIXED (yahi issue tha)
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return view('index');
// });



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('shop', [HomeController::class, 'shop'])->name('shop');

Route::get('products/list', [ProductController::class, 'index'])->name('products.index');
Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('products/store', [ProductController::class, 'store'])->name('products.store');
// Route::get('product-details/{id}', [ProductController::class, 'show'])->name('product-details');

// Route::get('shop', function () {
//     return view('shop');
// })->name('shop');

Route::get('admin/login', function () {
    return view('admin-panel.login');
})->name('login');

// Route::get('cart', function () {
//     return view('cart');
// })->name('cart');

// Route::get('checkout', function () {
//     return view('checkout');
// })->name('checkout');

Route::get('testinonial', function () {
    return view('testinonial');
})->name('testinonial');

Route::get('contact', function () {
    return view('contact');
})->name('contact');

// Route::get('product-details', function () {
//     return view('product-details');
// })->name('product-details');

Route::get('admin/register', [RegisterController::class, 'create'])->name('admin.register');
Route::post('admin/store', [RegisterController::class, 'register'])->name('admin.store');

Route::post('admin/login', [LoginController::class, 'login'])->name('admin.login');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function (){

Route::get('dashboard', function () {
    return view('admin-panel.dashboard');
})->name('dashboard');


Route::get('users/list', [UserController::class, 'index'])->name('users.list');
Route::middleware(['auth'])->group(function () {

    Route::post('add/cart', [ProductController::class, 'addCart'])->name('add.cart');
    Route::post('update/cart', [ProductController::class, 'updateCart'])->name('update.cart');
    Route::delete('remove/cart', [ProductController::class, 'removeCart'])->name('remove.cart');
    Route::get('total/payout', [ProductController::class, 'totalPayout'])->name('total.payout');

});


   Route::get('cart', [ProductController::class, 'cart'])->name('cart');
   Route::get('checkout', [ProductController::class, 'checkout'])->name('checkout');
Route::get('shop-details', [ProductController::class, 'shop_details'])->name('shop-details');

    

Route::prefix('products')->group(function(){

Route::get('list', [ProductController::class, 'index'])
    ->name('products.list');

Route::get('create', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('store', [ProductController::class, 'store'])
    ->name('products.store');

});


    });
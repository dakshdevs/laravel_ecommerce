<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;


//register AND login
Route::get('/form', [UserController::class, 'viewForm']);
Route::POST('/addUser', [UserController::class, 'store']);
Route::get('/loginForm', [UserController::class, 'login']);
Route::get('/', [UserController::class, 'home']);
Route::post('/checkAuth', [UserController::class, 'checkAuth']);

Route::middleware('userAuth')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard']);
    //CRUD operation
    Route::get('/check_product', [ProductController::class, 'index']);

    Route::post('/post', [ProductController::class, 'store']);
    Route::get('/see_product', [ProductController::class, 'see_product']);

    Route::get('/edit/{id}', [ProductController::class, 'edit']);
    Route::get('/orders', [ProductController::class, 'Orders']);

    Route::put('/update/{id}', [ProductController::class, 'update']);
    Route::post('/status/{id}', [ProductController::class, 'status']);

    Route::delete('/delete/{id}', [ProductController::class, 'destroy']);
});
//Dashboard

Route::get('/logout', function () {
    session()->forget([
        "user_id",
        "role",
        "name"
    ]);
    return redirect('/loginForm');
});
//Session
Route::get('/getSession', [SessionController::class, 'getSession']);
Route::get('/setSession', [SessionController::class, 'setSession']);
Route::get('/destroySession', [SessionController::class, 'destroySession']);


//cart
Route::post('/addToCart', [CartController::class, 'cart_store']);
Route::post('/quantity/{id}', [CartController::class, 'quantity']);
Route::get('/checkoutPage', [CartController::class, 'checkout']);
Route::post('/checkout', [CartController::class, 'final']);


Route::get('/shop', [ProductController::class, 'shop']);
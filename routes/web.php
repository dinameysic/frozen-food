<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\OrderController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    // PRODUK
    Route::get('/products', [AdminProductController::class, 'index']);
    Route::get('/products/create', [AdminProductController::class, 'create']);
    Route::post('/products/store', [AdminProductController::class, 'store']);
    Route::get('/products/edit/{id}', [AdminProductController::class, 'edit']);
    Route::post('/products/update/{id}', [AdminProductController::class, 'update']);
    Route::get('/products/delete/{id}', [AdminProductController::class, 'destroy']);

    // PESANAN
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::post('/orders/update-status/{id}', [AdminOrderController::class, 'updateStatus']);
});


Route::middleware(['auth'])->group(function () {

    Route::get('/', [ProductController::class, 'index']);

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/cart/update/{id}', [CartController::class, 'update']);
    Route::get('/cart/delete/{id}', [CartController::class, 'delete']);

    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout/process', [CheckoutController::class, 'process']);

    Route::get('/orders', [OrderController::class, 'index']);
});